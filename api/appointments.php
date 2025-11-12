<?php
require __DIR__ . '/../config/db.php';
$method = $_SERVER['REQUEST_METHOD'];

function overlapClause() { return 'NOT( end_time<=? OR start_time>=? )'; }

if ($method === 'POST') {
  // Tạo lịch
  $customer_id  = (int)($_POST['customer_id'] ?? 0);
  $service_id   = (int)($_POST['service_id'] ?? 0);
  $package_id   = isset($_POST['package_id']) && $_POST['package_id']!=='' ? (int)$_POST['package_id'] : null;
  $date         = $_POST['date'] ?? date('Y-m-d');
  $start_time   = $_POST['start_time'] ?? '09:00:00';
  $room_id      = (int)($_POST['room_id'] ?? 0);
  $technician_id= (int)($_POST['technician_id'] ?? 0);
  $notes        = $_POST['notes'] ?? null;

  if (!$customer_id || !$service_id || !$room_id || !$technician_id) json_out(['error'=>'Thiếu dữ liệu'],400);

  // Lấy service duration + min_gap_days
  $svc = db()->prepare('SELECT duration_min, min_gap_days FROM services WHERE id=? AND active=1');
  $svc->execute([$service_id]);
  $service = $svc->fetch();
  if (!$service) json_out(['error'=>'Service không tồn tại/không active'],400);
  $end_time = date('H:i:s', strtotime($start_time . ' +' . (int)$service['duration_min'] . ' minutes'));

  // Check trùng KTV/ROOM
  $q = 'SELECT id FROM appointments WHERE date=? AND status NOT IN ("CANCELLED","NO_SHOW") AND ' . overlapClause();
  $techBusy = db()->prepare($q.' AND technician_id=? LIMIT 1');
  $techBusy->execute([$date,$start_time,$end_time,$technician_id]);
  if ($techBusy->fetch()) json_out(['error'=>'KTV bận khung giờ này'],409);

  $roomBusy = db()->prepare($q.' AND room_id=? LIMIT 1');
  $roomBusy->execute([$date,$start_time,$end_time,$room_id]);
  if ($roomBusy->fetch()) json_out(['error'=>'Phòng/Giường bận khung giờ này'],409);

  // Check min_gap_days theo lần DONE gần nhất của cùng service
  $last = db()->prepare('SELECT date FROM appointments WHERE customer_id=? AND service_id=? AND status="DONE" ORDER BY date DESC, id DESC LIMIT 1');
  $last->execute([$customer_id,$service_id]);
  $warn_gap = false; $gap_days = null; $min_gap = (int)$service['min_gap_days'];
  if ($row=$last->fetch()) {
    $gap_days = (new DateTime($row['date']))->diff(new DateTime($date))->days;
    if ($gap_days < $min_gap) $warn_gap = true; // chỉ cảnh báo, vẫn cho đặt
  }

  // Tạo
  $ins = db()->prepare('INSERT INTO appointments(customer_id, service_id, package_id, date, start_time, end_time, room_id, technician_id, notes) VALUES(?,?,?,?,?,?,?,?,?)');
  $ins->execute([$customer_id,$service_id,$package_id,$date,$start_time,$end_time,$room_id,$technician_id,$notes]);
  $id = db()->lastInsertId();

  json_out(['ok'=>true,'id'=>$id,'warn_gap'=>$warn_gap,'gap_days'=>$gap_days,'min_gap_days'=>$min_gap]);
}

if ($method === 'PATCH') {
  // Đổi trạng thái (DONE / NO_SHOW / CANCELLED)
  parse_str(file_get_contents('php://input'), $_PATCH);
  $id = (int)($_PATCH['id'] ?? 0);
  $status = $_PATCH['status'] ?? '';
  if (!$id || !in_array($status,['DONE','NO_SHOW','CANCELLED','CONFIRMED','IN_SERVICE'])) json_out(['error'=>'Thiếu/Trạng thái không hợp lệ'],400);

  // Lấy appointment + gói
  $stmt = db()->prepare('SELECT a.*, p.type AS pkg_type, p.remaining_sessions FROM appointments a LEFT JOIN packages p ON p.id=a.package_id WHERE a.id=?');
  $stmt->execute([$id]);
  $a = $stmt->fetch();
  if (!$a) json_out(['error'=>'Không tìm thấy lịch'],404);

  // Cập nhật trạng thái
  $up = db()->prepare('UPDATE appointments SET status=?, updated_at=NOW() WHERE id=?');
  $up->execute([$status,$id]);

  // Nếu DONE → xử lý gói
  if ($status==='DONE' && $a['package_id']) {
    if ($a['pkg_type']==='SESSIONS') {
      // Trừ 1 buổi, không âm
      $cur = (int)$a['remaining_sessions'];
      if ($cur>0) {
        db()->prepare('UPDATE packages SET remaining_sessions=remaining_sessions-1 WHERE id=? AND remaining_sessions>0')->execute([$a['package_id']]);
        db()->prepare('INSERT INTO package_logs(package_id, appointment_id, delta_sessions, note) VALUES(?,?,?,?)')
          ->execute([$a['package_id'],$id,-1,'Hoàn tất buổi, trừ 1']);
      }
    } else {
      // ONE_YEAR / FOREVER: chỉ ghi log
      db()->prepare('INSERT INTO package_logs(package_id, appointment_id, delta_sessions, note) VALUES(?,?,NULL,?)')
        ->execute([$a['package_id'],$id,'Hoàn tất buổi (gói không trừ)']);
    }
  }

  json_out(['ok'=>true]);
}

if ($method === 'GET') {
  // Lấy lịch theo ngày
  $date = $_GET['date'] ?? date('Y-m-d');
  $rows = db()->prepare('SELECT a.*, c.full_name AS customer_name, c.phone AS customer_phone, s.name_vi AS service_name, r.name AS room_name, e.full_name AS technician_name
                         FROM appointments a
                         JOIN customers c ON c.id=a.customer_id
                         JOIN services s ON s.id=a.service_id
                         JOIN rooms r ON r.id=a.room_id
                         JOIN employees e ON e.id=a.technician_id
                         WHERE a.date=? ORDER BY a.start_time');
  $rows->execute([$date]);
  json_out($rows->fetchAll());
}

json_out(['error'=>'Method not allowed'],405);
