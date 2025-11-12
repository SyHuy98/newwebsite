<?php
require __DIR__ . '/../config/db.php';

$date       = $_GET['date'] ?? date('Y-m-d');
$service_id = (int)($_GET['service_id'] ?? 0);
$start_time = $_GET['start_time'] ?? '09:00:00';
$duration   = 0;

// Lấy duration service
if ($service_id) {
  $stmt = db()->prepare('SELECT duration_min, room_type FROM services WHERE id=?');
  $stmt->execute([$service_id]);
  $svc = $stmt->fetch();
  if ($svc) $duration = (int)$svc['duration_min'];
}

$end_time = date('H:i:s', strtotime("$start_time +$duration minutes"));

// KTV bận trong khoảng -> loại
$busyTech = db()->prepare('SELECT DISTINCT technician_id FROM appointments WHERE date=? AND status NOT IN ("CANCELLED","NO_SHOW") AND NOT( end_time<=? OR start_time>=? )');
$busyTech->execute([$date, $start_time, $end_time]);
$busyTechIds = array_column($busyTech->fetchAll(), 'technician_id');

// Room bận trong khoảng -> loại
$busyRoom = db()->prepare('SELECT DISTINCT room_id FROM appointments WHERE date=? AND status NOT IN ("CANCELLED","NO_SHOW") AND NOT( end_time<=? OR start_time>=? )');
$busyRoom->execute([$date, $start_time, $end_time]);
$busyRoomIds = array_column($busyRoom->fetchAll(), 'room_id');

$tech = db()->query('SELECT id, full_name, level FROM employees WHERE active=1 AND role="technician" ORDER BY level DESC')->fetchAll();
$rooms = db()->query('SELECT id, name, room_type FROM rooms ORDER BY id')->fetchAll();

$freeTech = array_values(array_filter($tech, fn($t)=>!in_array($t['id'],$busyTechIds)));
$freeRooms = array_values(array_filter($rooms, fn($r)=>!in_array($r['id'],$busyRoomIds)));

json_out(['date'=>$date,'start_time'=>$start_time,'end_time'=>$end_time,'free_technicians'=>$freeTech,'free_rooms'=>$freeRooms]);
