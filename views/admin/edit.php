<h2 class="mb-4">Edit Data Wisata</h2>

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
    <input
      type="text"
      name="nama"
      class="form-control"
      value="<?= htmlspecialchars($wisata['nama']) ?>"
      required>
  </div>

  <div class="mb-3">
    <label class="form-label">Lokasi</label>
    <input
      type="text"
      name="lokasi"
      class="form-control"
      value="<?= htmlspecialchars($wisata['lokasi']) ?>"
      required>
  </div>

  <div class="mb-3">
    <label class="form-label">Harga Tiket</label>
    <input
      type="number"
      name="harga"
      class="form-control"
      value="<?= htmlspecialchars($wisata['harga']) ?>"
      required>
  </div>

  <div class="mb-3">
    <label class="form-label">Deskripsi</label>
    <textarea
      name="deskripsi"
      class="form-control"
      rows="5"
      required><?= htmlspecialchars($wisata['deskripsi']) ?></textarea>
  </div>

  <div class="mb-3">
    <label class="form-label">Gambar Saat Ini</label><br>

    <img
      src="<?= $baseUrl ?>/uploads/<?= htmlspecialchars($wisata['gambar']) ?>"
      alt="gambar"
      class="img-thumbnail mb-2"
      style="max-width: 200px">

    <div class="mt-2">
      <label class="form-label">Ganti Gambar (opsional)</label>
      <input type="file" name="gambar" class="form-control" accept="image/*">
    </div>
  </div>

  <div class="d-flex gap-2">
    <button class="btn btn-primary">Update</button>
    <a href="dashboard.php" class="btn btn-secondary">Batal</a>
  </div>

</form>