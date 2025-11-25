<?php

function render($view, $data = [])
{
  $viewsPath = __DIR__ . '/../views/';

  // variabel view dibuat lokal
  extract($data);

  // ambil output view → masuk ke $content
  ob_start();
  include $viewsPath . $view . '.php';
  $content = ob_get_clean();

  // tampilkan ke layout utama
  include $viewsPath . 'layout.php';
}
