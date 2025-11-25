<h2 class="mb-4">Daftar Tempat Wisata</h2>

<?php if (empty($wisata)): ?>
  <div class="alert alert-info">Belum ada data wisata.</div>
<?php else: ?>
  <div class="row g-4">

    <?php foreach ($wisata as $w): ?>
      <div class="col-md-4">
        <div class="card h-100">
          <img
            src="uploads/<?= htmlspecialchars($w['gambar']) ?>"
            class="card-img-top"
            alt="<?= htmlspecialchars($w['nama']) ?>">

          <div class="card-body">
            <h5 class="card-title"><?= htmlspecialchars($w['nama']) ?></h5>
            <p class="card-text">
              <?= substr(htmlspecialchars($w['deskripsi']), 0, 80) ?>...
            </p>
          </div>

          <div class="card-footer bg-white">
            <a href="detail.php?id=<?= $w['id'] ?>" class="btn btn-primary w-100">
              Lihat Detail
            </a>
          </div>
        </div>
      </div>
    <?php endforeach; ?>

  </div>
<?php endif; ?>