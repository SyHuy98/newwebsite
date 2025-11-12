<?php
require __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
  $customer_id = (int)($_POST['customer_id'] ?? 0);
  $service_id  = (int)($_POST['service_id'] ?? 0);
  $type        = $_POST['type'] ?? 'SESSIONS';
  $total       = isset($_POST['total_sessions']) ? (int)$_POST['total_sessions'] : null;
  $remaining   = $total;
  $end_date    = null;
  if ($type === 'ONE_YEAR') {
    $total = null; $remaining = null;
    $end_date = date('Y-m-d', strtotime('+1 year'));
  }
  if (!$customer_id || !$service_id) json_out(['error' => 'Thiếu thông tin'], 400);
  $stmt = db()->prepare('INSERT INTO packages(customer_id, service_id, type, total_sessions, remaining_sessions, end_date) VALUES(?,?,?,?,?,?)');
  $stmt->execute([$customer_id, $service_id, $type, $total, $remaining, $end_date]);
  json_out(['ok' => true, 'id' => db()->lastInsertId()]);
}

if ($method === 'GET') {
  $customer_id = (int)($_GET['customer_id'] ?? 0);
  if ($customer_id) {
    $stmt = db()->prepare('SELECT p.*, s.name_vi FROM packages p JOIN services s ON s.id=p.service_id WHERE p.customer_id=? ORDER BY p.id DESC');
    $stmt->execute([$customer_id]);
    json_out($stmt->fetchAll());
  }
  json_out(['error' => 'Thiếu customer_id'], 400);
}

json_out(['error' => 'Method not allowed'], 405);
