<?php
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/database.php';
require __DIR__ . '/../inc/functions.php';

$id = $_GET['id'] ?? null;
if (!$id) {
  header("Location: index.php");
  exit;
}

// 1) Ambil data dulu untuk hapus gambar
$stmt = $pdo->prepare("SELECT gambar FROM wisata WHERE id = ?");
$stmt->execute([$id]);
$record = $stmt->fetch();

if (!$record) {
  header("Location: index.php");
  exit;
}

// 2) Hapus gambar jika ada
$gambarPath = __DIR__ . '/../uploads/' . $record['gambar'];
if ($record['gambar'] && file_exists($gambarPath)) {
  unlink($gambarPath);
}

// 3) Hapus row dari database
$stmt = $pdo->prepare("DELETE FROM wisata WHERE id = ?");
$stmt->execute([$id]);

// 4) Redirect kembali ke index
header("Location: dashboard.php");
exit;
