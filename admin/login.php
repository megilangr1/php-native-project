<?php
session_start();
require __DIR__ . '/../inc/database.php';
require __DIR__ . '/../inc/functions.php';

// jika sudah login → lempar ke dashboard
if (isset($_SESSION['admin'])) {
  header("Location: dashboard.php");
  exit;
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $username = trim($_POST['username'] ?? '');
  $password = trim($_POST['password'] ?? '');

  $stmt = $pdo->prepare("SELECT * FROM admin WHERE username = ?");
  $stmt->execute([$username]);
  $admin = $stmt->fetch();

  if (!$admin || (md5($password) !== $admin['password'])) {
    $error = "Username atau password salah!";
  } else {
    $_SESSION['admin'] = $admin['username'];
    header("Location: dashboard.php");
    exit;
  }
}

$baseUrl = baseUrl();
include __DIR__ . '/../views/admin/login.php';
