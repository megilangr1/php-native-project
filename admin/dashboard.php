<?php
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/database.php';
require __DIR__ . '/../inc/functions.php';

$stmt = $pdo->query("SELECT * FROM wisata ORDER BY id DESC");
$wisata = $stmt->fetchAll();

render('admin/dashboard', [
  'title' => 'Dashboard – Data Wisata',
  'wisata' => $wisata
]);
