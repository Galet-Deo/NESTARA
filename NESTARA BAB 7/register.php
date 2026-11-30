<?php
session_start();require_once __DIR__.'/config/database.php';$registerError='';
if($_SERVER['REQUEST_METHOD']==='POST'){try{$name=trim($_POST['name']??'');$email=strtolower(trim($_POST['email']??''));$password=(string)($_POST['password']??'');$confirm=(string)($_POST['confirmPassword']??'');if(!$name||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($password)<8)throw new RuntimeException('Lengkapi nama, email valid, dan password minimal 8 karakter.');if($password!==$confirm)throw new RuntimeException('Konfirmasi password tidak sama.');$s=db()->prepare('INSERT INTO customers(name,email,password_hash) VALUES(?,?,?)');$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);header('Location: login.php?registered=1');exit;}catch(Throwable $x){$registerError=$x instanceof PDOException?'Email tersebut sudah digunakan.':$x->getMessage();}}
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NESTARA — Daftar Akun</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page register-page">
  <main class="auth-layout">
    <section class="auth-visual register-visual">
      <a class="auth-brand" href="index.php">NESTARA</a>
      <div><span class="auth-eyebrow">MULAI PERJALANAN BARU</span><h1>Satu langkah lebih dekat dengan rumah impian.</h1><p>Buat akun NESTARA untuk menemukan inspirasi hunian, menyimpan pilihan rumah, dan mengajukan pembelian dengan lebih mudah.</p></div>
      <span class="auth-visual-foot">Temukan ruang untuk cerita barumu.</span>
    </section>
    <section class="auth-card-wrap">
      <a class="auth-back" href="index.php">← Kembali ke Home</a>
      <div class="auth-card register-card"><?php if($registerError): ?><p class="login-note" role="alert"><?=e($registerError)?></p><?php endif; ?>
        <h2>Buat akun baru</h2><p class="auth-subtitle">Daftar gratis dan mulai jelajahi NESTARA.</p>
        <form id="standaloneRegisterForm" method="post" action="register.php">
          <div class="login-field"><label for="standaloneRegisterName">Nama lengkap</label><input id="standaloneRegisterName" name="name" type="text" autocomplete="name" placeholder="Masukkan nama lengkap" required></div>
          <div class="login-field"><label for="standaloneRegisterEmail">Alamat email</label><input id="standaloneRegisterEmail" name="email" type="email" autocomplete="email" placeholder="nama@email.com" required></div>
          <div class="login-field"><label for="standaloneRegisterPassword">Password</label><input id="standaloneRegisterPassword" name="password" type="password" autocomplete="new-password" minlength="8" placeholder="Minimal 8 karakter" required></div>
          <div class="login-field"><label for="standaloneConfirmPassword">Konfirmasi password</label><input id="standaloneConfirmPassword" name="confirmPassword" type="password" autocomplete="new-password" minlength="8" placeholder="Ulangi password" required></div>
          <label class="auth-terms"><input type="checkbox" required> Saya menyetujui ketentuan penggunaan NESTARA.</label>
          <button class="login-submit" type="submit">Buat Akun →</button>
        </form>
        <p class="login-register">Sudah punya akun? <a href="login.php">Masuk di sini</a></p>
        <p class="login-note">Akunmu akan tersimpan dengan aman di NESTARA.</p>
      </div>
    </section>
  </main>
  <script src="js/main.js" defer></script>
</body></html>