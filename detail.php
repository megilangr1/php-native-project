<?php

require __DIR__ . '/inc/database.php';
require __DIR__ . '/inc/functions.php';

// ambil id
$id = $_GET['id'] ?? 0;

// query data
$stmt = $pdo->prepare("SELECT * FROM wisata WHERE id = ?");
$stmt->execute([$id]);
$w = $stmt->fetch();

if (!$w) {
  // jika data tidak ditemukan
  render('detail', [
    'title' => 'Data Tidak Ditemukan',
    'error' => 'Data wisata tidak ditemukan.'
  ]);
  exit;
}

render('detail', [
  'title' => $w['nama'],
  'w' => $w
]);
