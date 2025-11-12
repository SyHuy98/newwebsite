<?php
require __DIR__ . '/../config/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
  $rows = db()->query('SELECT * FROM services WHERE active=1 ORDER BY name_vi')->fetchAll();
  json_out($rows);
}

json_out(['error' => 'Method not allowed'], 405);
