<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NESTARA — Lupa Password</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body class="auth-page">
  <main class="auth-layout">
    <section class="auth-visual">
      <a class="auth-brand" href="index.php">NESTARA</a>
      <div>
        <span class="auth-eyebrow">BANTUAN AKUN NESTARA</span>
        <h1>Akses kembali rumah impianmu.</h1>
        <p>Jangan khawatir jika kamu lupa password. Masukkan alamat email akunmu untuk memulai proses pemulihan akses.</p>
      </div>
      <span class="auth-visual-foot">Hunian nyaman, hidup lebih berarti.</span>
    </section>

    <section class="auth-card-wrap">
      <a class="auth-back" href="login.php">← Kembali ke Masuk</a>

      <div class="auth-card forgot-card" id="forgotFormView">
        <h2>Lupa password?</h2>
        <p class="auth-subtitle">Masukkan email yang terdaftar. Kami akan menyiapkan instruksi pemulihan akun.</p>

        <form id="forgotPasswordForm" onsubmit="handleForgotPasswordForm(event)">
          <div class="login-field">
            <label for="forgotEmail">Alamat email</label>
            <input id="forgotEmail" name="email" type="email" autocomplete="email" placeholder="nama@email.com" required>
          </div>
          <button class="login-submit" type="submit">Kirim Instruksi →</button>
        </form>

        <p class="login-register">Ingat password kamu? <a href="login.php">Masuk di sini</a></p>
        <p class="login-note">Demo tampilan: pengiriman email pemulihan belum terhubung ke sistem akun.</p>
      </div>

      <div class="auth-card forgot-card forgot-success" id="forgotSuccessView" hidden>
        <div class="auth-icon forgot-success-icon">✓</div>
        <span class="auth-eyebrow forgot-success-eyebrow">PERMINTAAN DIPROSES</span>
        <h2>Periksa emailmu</h2>
        <p class="auth-subtitle">Permintaan pemulihan untuk alamat berikut berhasil disiapkan:</p>
        <div class="forgot-email-display" id="forgotSuccessEmail"></div>
        <p class="forgot-demo-note">Ini adalah konfirmasi simulasi. Belum ada email atau tautan reset password yang benar-benar dikirim.</p>
        <a class="login-submit forgot-back-button" href="login.php">Kembali ke Halaman Masuk</a>
      </div>
    </section>
  </main>
  <script src="js/main.js" defer></script>
</body>
</html>
