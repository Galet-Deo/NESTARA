<?php
session_start();require_once __DIR__.'/config/database.php';$loginError='';
if($_SERVER['REQUEST_METHOD']==='POST'){try{$email=strtolower(trim($_POST['email']??''));$s=db()->prepare('SELECT * FROM customers WHERE email=?');$s->execute([$email]);$a=$s->fetch();if($a&&password_verify((string)($_POST['password']??''),$a['password_hash']??'')){session_regenerate_id(true);$_SESSION['customer_id']=$a['id'];$_SESSION['customer_name']=$a['name'];header('Location: cari-beli.php');exit;}$loginError='Email atau password tidak cocok.';}catch(Throwable $x){$loginError='Database belum siap. Impor database/schema.sql terlebih dahulu.';}}
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NESTARA — Masuk</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
  <main class="auth-layout">
    <section class="auth-visual">
      <a class="auth-brand" href="index.php">NESTARA</a>
      <div><span class="auth-eyebrow">SELAMAT DATANG KEMBALI</span><h1>Rumah impianmu dimulai dari sini.</h1><p>Masuk untuk menyimpan rumah favorit, menjelajahi hunian pilihan, dan melanjutkan perjalanan menemukan tempat terbaik untuk pulang.</p></div>
      <span class="auth-visual-foot">Hunian nyaman, hidup lebih berarti.</span>
    </section>
    <section class="auth-card-wrap">
      <a class="auth-back" href="index.php">← Kembali ke Home</a>
      <div class="auth-card"><?php if(isset($_GET["registered"])): ?><p class="login-note">Akun berhasil dibuat. Silakan masuk.</p><?php endif; ?><?php if($loginError): ?><p class="login-note" role="alert"><?=e($loginError)?></p><?php endif; ?>
        <h2>Selamat datang!</h2><p class="auth-subtitle">Silakan masuk ke akun NESTARA kamu.</p>
        <form id="standaloneLoginForm" method="post" action="login.php">
          <div class="login-field"><label for="standaloneLoginEmail">Alamat email</label><input id="standaloneLoginEmail" name="email" type="email" autocomplete="email" placeholder="nama@email.com" required></div>
          <div class="login-field"><label for="standaloneLoginPassword">Password</label><input id="standaloneLoginPassword" name="password" type="password" autocomplete="current-password" minlength="6" placeholder="Masukkan password" required></div>
          <div class="login-options"><label><input type="checkbox" id="standaloneRemember"> Ingat saya</label><a href="lupa-password.php">Lupa password?</a></div>
          <button class="login-submit" type="submit">Masuk ke NESTARA →</button>
        </form>
        <p class="login-register">Belum punya akun? <a href="register.php">Daftar sekarang</a></p>
        <p class="login-note">Masuk untuk melanjutkan perjalanan menemukan rumah impianmu.</p>
      </div>
    </section>
  </main>
  <script src="js/main.js" defer></script>
</body></html>