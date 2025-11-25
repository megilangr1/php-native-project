<?php
$current_uri = $_SERVER['REQUEST_URI'];
$isAdminPage = strpos($current_uri, '/admin') !== false;
?>

<?php if ($isAdminPage): ?>
  <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= $baseUrl ?>/admin/dashboard.php">Admin Panel</a>

      <div class="d-flex">
        <a href="<?= $baseUrl ?>" class="btn btn-sm btn-success me-2">Halaman Utama Web</a>
        <a href="<?= $baseUrl ?>/admin/logout.php" class="btn btn-sm btn-danger">Logout</a>
      </div>
    </div>
  </nav>
<?php endif; ?>

<?php if (!$isAdminPage): ?>
  <nav class="navbar navbar-expand-lg navbar-light bg-light mb-4">
    <div class="container">
      <a class="navbar-brand" href="<?= $baseUrl ?>">Wisata</a>

      <div class="d-flex">
        <a href="<?= $baseUrl ?>/admin/dashboard.php" class="btn btn-sm btn-primary me-2">Halaman Admin</a>
      </div>
    </div>
  </nav>
<?php endif; ?>