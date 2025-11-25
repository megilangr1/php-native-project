<h2 class="mb-4">Tambah Data Wisata</h2>

<?php if (!empty($errors)): ?>
  <div class="alert alert-danger">
    <ul class="m-0 ps-3">
      <?php foreach ($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form method="POST" enctype="multipart/form-data">

  <div class="mb-3">
    <label class="form-label">Nama Wisata</label>
    <input type="text" name="nama" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input type="text" name="lokasi" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Harga Tiket</label>
    <input type="number" name="harga" class="form-control" required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea name="deskripsi" class="form-control" rows="5" required></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar</label>
    <input type="file" name="gambar" class="form-control" accept="image/*" required>
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-primary">Simpan</button>
    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
  </div>

</form>