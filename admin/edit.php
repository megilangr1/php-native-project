<?php
require __DIR__ . '/../inc/auth.php';
require __DIR__ . '/../inc/database.php';
require __DIR__ . '/../inc/functions.php';

$id = $_GET['id'] ?? null;

if (!$id) {
  die("ID tidak ditemukan.");
}

// ambil data lama
$stmt = $pdo->prepare("SELECT * FROM wisata WHERE id = ?");
$stmt->execute([$id]);
$wisata = $stmt->fetch();

if (!$wisata) {
  die("Data tidak ditemukan.");
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama       = trim($_POST['nama'] ?? '');
  $lokasi     = trim($_POST['lokasi'] ?? '');
  $harga      = trim($_POST['harga'] ?? '');
  $deskripsi  = trim($_POST['deskripsi'] ?? '');

  // Validasi
  if ($nama === '')       $errors[] = "Nama wajib diisi.";
  if ($lokasi === '')     $errors[] = "Lokasi wajib diisi.";
  if ($harga === '' || !is_numeric($harga)) {
    $errors[] = "Harga harus angka.";
  }
  if ($deskripsi === '')  $errors[] = "Deskripsi wajib diisi.";

  // Gambar
  $gambarBaru = $_FILES['gambar'] ?? null;
  $namaFileFinal = $wisata['gambar']; // default: gunakan gambar lama

  // Jika user upload gambar baru
  if ($gambarBaru && $gambarBaru['error'] === UPLOAD_ERR_OK) {

    $ext = strtolower(pathinfo($gambarBaru['name'], PATHINFO_EXTENSION));
    $allowed = ['jpg', 'jpeg', 'png', 'webp'];

    if (!in_array($ext, $allowed)) {
      $errors[] = "Format gambar harus JPG/PNG/WEBP.";
    } else {
      // buat nama unik
      $namaFileFinal = time() . '_' . rand(1000, 9999) . '.' . $ext;

      // pindahkan file
      move_uploaded_file(
        $gambarBaru['tmp_name'],
        __DIR__ . '/../uploads/' . $namaFileFinal
      );

      // hapus gambar lama
      $old = __DIR__ . '/../uploads/' . $wisata['gambar'];
      if (file_exists($old)) {
        unlink($old);
      }
    }
  }

  // jika tidak ada error → update
  if (empty($errors)) {

    $stmt = $pdo->prepare("
            UPDATE wisata 
            SET nama = ?, lokasi = ?, harga = ?, deskripsi = ?, gambar = ?
            WHERE id = ?
        ");

    $stmt->execute([
      $nama,
      $lokasi,
      $harga,
      $deskripsi,
      $namaFileFinal,
      $id
    ]);

    header("Location: dashboard.php");
    exit;
  }
}

// render view
render('admin/edit', [
  'title' => 'Edit Data Wisata',
  'wisata' => $wisata,
  'errors' => $errors
]);
