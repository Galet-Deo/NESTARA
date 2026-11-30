<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NESTARA — Kontak Kami</title>
  <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-current-page="contact">
<header class="navbar"><div class="nav-content">
  <a class="logo" href="index.php"><div class="logo-text">NESTARA</div></a>
  <nav class="nav-links">
    <a data-nav="home" href="index.php">Home</a><a data-nav="properties" href="cari-beli.php">Cari &amp; Beli Rumah</a>
    <a data-nav="locations" href="lokasi.php">Lokasi</a><a data-nav="about" href="tentang.php">Tentang Kami</a><a data-nav="contact" href="kontak.php">Kontak Kami</a>
  </nav>
  <div class="nav-actions"><a class="login-btn" href="login.php">Masuk</a></div>
</div></header>
<main>
  <section class="contact-hero"><div class="container"><small>KAMI SIAP MEMBANTU</small><h1>Hubungi Tim NESTARA</h1><p>Punya pertanyaan tentang rumah, jadwal survei, atau proses pembelian? Ceritakan kebutuhanmu. Tim kami siap membantu memberikan informasi yang kamu perlukan.</p></div></section>
  <section class="container contact-layout">
    <aside class="contact-info-card"><h2>Informasi Kontak</h2><p>Hubungi kami melalui informasi di bawah ini atau kirim pesan melalui formulir. Kami akan membantu mengarahkan pertanyaanmu kepada tim yang tepat.</p>
      <div class="contact-item"><div class="contact-icon">☎</div><div><strong>Telepon / WhatsApp</strong><span>+62 812-0000-0000<br>Senin–Sabtu, 09.00–17.00 WIB</span></div></div>
      <div class="contact-item"><div class="contact-icon">✉</div><div><strong>Email</strong><span>halo@nestara.id</span></div></div>
      <div class="contact-item"><div class="contact-icon">⌖</div><div><strong>Alamat</strong><span>Malang, Jawa Timur, Indonesia</span></div></div>
      <div class="contact-item"><div class="contact-icon">◷</div><div><strong>Jam Operasional</strong><span>Senin–Sabtu: 09.00–17.00 WIB<br>Minggu &amp; hari libur: tutup</span></div></div>
    </aside>
    <section class="contact-form-card"><div id="contactFormView"><?php if(isset($_GET["sent"])): ?><div class="contact-success"><h3>Pesan Berhasil Dikirim!</h3><p>Pesanmu sudah masuk ke tim NESTARA.</p></div><?php endif; ?><h2>Kirim Pesan</h2><p>Isi formulir berikut dan tim NESTARA akan menindaklanjuti pesanmu.</p>
      <form class="contact-form" method="post" action="submit-contact.php">
        <div class="contact-field"><label for="contactName">Nama lengkap</label><input name="name" id="contactName" type="text" placeholder="Nama kamu" required></div>
        <div class="contact-field"><label for="contactEmail">Email</label><input name="email" id="contactEmail" type="email" placeholder="nama@email.com" required></div>
        <div class="contact-field"><label for="contactPhone">Nomor WhatsApp</label><input name="phone" id="contactPhone" type="tel" placeholder="08xxxxxxxxxx" required></div>
        <div class="contact-field"><label for="contactSubject">Topik pesan</label><select name="subject" id="contactSubject" required><option value="">Pilih topik</option><option>Informasi rumah</option><option>Jadwal survei</option><option>Proses pembelian</option><option>Keluhan atau bantuan</option><option>Lainnya</option></select></div>
        <div class="contact-field full"><label for="contactMessage">Pesan</label><textarea name="message" id="contactMessage" rows="5" placeholder="Tuliskan pesan atau pertanyaanmu..." required></textarea></div>
        <button class="contact-submit" type="submit">Kirim Pesan →</button>
      </form></div>
      <div class="contact-success" id="contactSuccess" hidden>
        <div class="success-icon">✓</div>
        <span class="contact-success-label">KONFIRMASI PESAN</span>
        <h3>Pesan Berhasil Dikirim!</h3>
        <p>Terima kasih, <strong id="contactSuccessName"></strong>. Pesanmu berhasil diproses pada simulasi website NESTARA.</p>
        <div class="contact-receipt">
          <div><span>Email</span><strong id="contactSuccessEmail">—</strong></div>
          <div><span>Topik pesan</span><strong id="contactSuccessSubject">—</strong></div>
        </div>
        <p class="contact-demo-note">Ini merupakan konfirmasi demo. Pesan belum dikirim ke email admin karena website belum terhubung ke backend.</p>
        <a class="contact-success-back" href="index.php">Kembali ke Beranda →</a>
      </div>
    </section>
  </section>
</main>
<footer><div class="container"><div class="footer-grid">
  <div class="footer-brand"><div class="logo"><div class="logo-text" style="color:white">NESTARA</div></div><p>Membantu kamu menemukan hunian yang nyaman, hangat, dan sesuai dengan cerita hidupmu.</p></div>
  <div><div class="footer-title">Navigasi</div><div class="footer-links"><a href="index.php">Home</a><a href="cari-beli.php">Cari &amp; Beli Rumah</a><a href="lokasi.php">Lokasi</a><a href="tentang.php">Tentang Kami</a><a href="kontak.php">Kontak Kami</a></div></div>
  <div><div class="footer-title">Bantuan</div><div class="footer-links"><a href="kontak.php">Hubungi Kami</a><a href="kontak.php">FAQ &amp; Bantuan</a></div></div>
  <div><div class="footer-title">Ikuti Kami</div><div class="footer-links"><a href="#">Instagram</a><a href="#">Facebook</a><a href="#">TikTok</a></div></div>
</div><div class="copyright"><span>© 2026 NESTARA. All rights reserved.</span><span>Made with ♡ for better living.</span></div></div></footer>
<script src="js/main.js" defer></script>
</body></html>