<?php
// header.php
session_start();
?>
<!doctype html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <title>DISPERKIM</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <div class="wrap">
      <div class="brand">
        <img src="images/logo_disperkim.png" alt="DISPERKIM" class="logo">
        <h1>DISPERKIM</h1>
      </div>
      <nav class="nav">
        <?php if(isset($_SESSION['user'])): ?>
          <span class="hello">Halo, <?=htmlspecialchars($_SESSION['user']['nama'])?> (<?=htmlspecialchars($_SESSION['user']['role'])?>)</span>
          <a href="logout.php">Logout</a>
        <?php else: ?>
          <a href="login-warga.php">Login Warga</a>
          <a href="login-admin.php">Login Admin</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <main class="container">
