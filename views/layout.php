<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <title><?= $title ?? "Website Wisata" ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>

  <?php include __DIR__ . '/components/navbar.php'; ?>

  <div class="container py-4">
    <?= $content ?>
  </div>

</body>

</html>