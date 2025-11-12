<?php
require __DIR__ . '/../config/db.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
  $full_name = trim($_POST['full_name'] ?? '');
  $phone     = trim($_POST['phone'] ?? '');
  $gender    = $_POST['gender'] ?? 'O';
  $note      = $_POST['note'] ?? null;
  if ($full_name === '' || $phone === '') json_out(['error' => 'Thiếu tên/SĐT'], 400);
  $stmt = db()->prepare('INSERT INTO customers(full_name, phone, gender, note) VALUES(?,?,?,?)');
  try {
    $stmt->execute([$full_name, $phone, $gender, $note]);
    json_out(['ok' => true, 'id' => db()->lastInsertId()]);
  } catch (PDOException $e) {
    json_out(['error' => $e->getMessage()], 500);
  }
}

if ($method === 'GET') {
  $q = trim($_GET['q'] ?? '');
  if ($q === '') {
    $rows = db()->query('SELECT * FROM customers ORDER BY id DESC LIMIT 50')->fetchAll();
    json_out($rows);
  }
  $stmt = db()->prepare('SELECT * FROM customers WHERE phone LIKE ? OR full_name LIKE ? ORDER BY id DESC LIMIT 50');
  $like = "%$q%";
  $stmt->execute([$like, $like]);
  json_out($stmt->fetchAll());
}

json_out(['error' => 'Method not allowed'], 405);
