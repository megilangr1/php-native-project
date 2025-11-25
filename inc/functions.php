<?php
function baseUrl()
{
  $protocol = 'http';
  if (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') $protocol = 'https';
  if (isset($_SERVER['SERVER_PORT']) && $_SERVER['SERVER_PORT'] == 443) $protocol = 'https';
  $baseUrl = $protocol . '://' . $_SERVER['HTTP_HOST'] . '/' . (explode('/', $_SERVER['SCRIPT_NAME'])[1] ?? "");

  return $baseUrl;
}


function render($view, $data = [])
{
  $data['baseUrl'] = baseUrl();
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
