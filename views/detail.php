<?php if (!empty($error)): ?>
  <div class="alert alert-danger"><?= $error ?></div>
  <a href="index.php" class="btn btn-secondary mt-3">Kembali</a>
  <?php return; ?>
<?php endif; ?>

<div class="row">
  <div class="col-md-6">
    <img
      src="uploads/<?= htmlspecialchars($w['gambar']) ?>"
      class="img-fluid rounded"
      alt="<?= htmlspecialchars($w['nama']) ?>">
  </div>

  <div class="col-md-6">
    <h2><?= htmlspecialchars($w['nama']) ?></h2>
    <p class="text-muted mb-1"><strong>Lokasi:</strong> <?= htmlspecialchars($w['lokasi']) ?></p>
    <p class="text-muted mb-3"><strong>Harga Tiket:</strong> Rp <?= number_format($w['harga'], 0, ',', '.') ?></p>

    <p><?= nl2br(htmlspecialchars($w['deskripsi'])) ?></p>

    <a href="index.php" class="btn btn-secondary mt-3">← Kembali</a>
  </div>
</div>