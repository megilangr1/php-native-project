<?php

require __DIR__ . '/inc/database.php';
require __DIR__ . '/inc/functions.php';

// ambil data wisata
$stmt = $pdo->query("SELECT * FROM wisata ORDER BY id DESC");
$wisata = $stmt->fetchAll();

render('home', [
  'title' => 'Daftar Wisata',
  'wisata' => $wisata,
]);
