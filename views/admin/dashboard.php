<div class="d-flex justify-content-between align-items-center mb-4">
  <h2>Data Wisata</h2>
  <a href="tambah.php" class="btn btn-primary">+ Tambah Wisata</a>
</div>

<?php if (empty($wisata)): ?>
  <div class="alert alert-info">Belum ada data wisata.</div>
<?php else: ?>

  <table class="table table-bordered align-middle">
    <thead class="table-light">
      <tr>
        <th width="60">ID</th>
        <th width="120">Gambar</th>
        <th>Nama</th>
        <th width="120">Harga</th>
        <th width="180">Aksi</th>
      </tr>
    </thead>

    <tbody>
      <?php foreach ($wisata as $w): ?>
        <tr>
          <td><?= $w['id'] ?></td>
          <td>
            <img src="<?= $baseUrl ?>/uploads/<?= htmlspecialchars($w['gambar']) ?>"
              class="img-thumbnail"
              style="width:100px; height:70px; object-fit:cover">
          </td>
          <td><?= htmlspecialchars($w['nama']) ?></td>
          <td>Rp <?= number_format($w['harga'], 0, ',', '.') ?></td>
          <td>
            <a href="edit.php?id=<?= $w['id'] ?>" class="btn btn-warning btn-sm">Edit</a>
            <a href="hapus.php?id=<?= $w['id'] ?>"
              class="btn btn-danger btn-sm"
              onclick="return confirm('Yakin ingin menghapus?')">
              Hapus
            </a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

<?php endif; ?>