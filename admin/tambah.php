<?php
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/database.php';
require __DIR__ . '/../inc/functions.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama       = trim($_POST['nama'] ?? '');
  $lokasi     = trim($_POST['lokasi'] ?? '');
  $harga      = trim($_POST['harga'] ?? '');
  $deskripsi  = trim($_POST['deskripsi'] ?? '');
  $gambar     = $_FILES['gambar'] ?? null;

  // Validasi
  if ($nama === '')       $errors[] = "Nama wajib diisi.";
  if ($lokasi === '')     $errors[] = "Lokasi wajib diisi.";
  if ($harga === '' || !is_numeric($harga)) {
    $errors[] = "Harga harus angka.";
  }
  if ($deskripsi === '')  $errors[] = "Deskripsi wajib diisi.";

  // Validasi gambar
  if (!$gambar || $gambar['error'] !== UPLOAD_ERR_OK) {
    $errors[] = "Gambar wajib diupload.";
  } else {
    $ext = strtolower(pathinfo($gambar['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
      $errors[] = "Format gambar harus JPG/PNG/WEBP.";
    }
  }

  // Jika lolos validasi
  if (empty($errors)) {

    // Nama file unik
    $namaFile = time() . '_' . rand(1000, 9999) . '.' . $ext;

    move_uploaded_file(
      $gambar['tmp_name'],
      __DIR__ . '/../uploads/' . $namaFile
    );

    // Insert DB
    $stmt = $pdo->prepare("
            INSERT INTO wisata (nama, lokasi, harga, deskripsi, gambar)
            VALUES (?, ?, ?, ?, ?)
        ");

    $stmt->execute([$nama, $lokasi, $harga, $deskripsi, $namaFile]);

    header("Location: dashboard.php");
    exit;
  }
}

// Render view
render('admin/tambah', [
  'title' => 'Tambah Data Wisata',
  'errors' => $errors
]);
