<?php
require_once __DIR__.'/config/database.php';
try { $publicProperties=db()->query("SELECT *, NAME AS name, STATUS AS status FROM properties WHERE status='Tersedia' ORDER BY created_at DESC")->fetchAll(); } catch(Throwable $ex) { $publicProperties=[]; }
?><!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NESTARA — Cari & Beli Rumah</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-current-page="properties">
<header class="navbar">
<div class="nav-content">
<a class="logo" href="index.php">

<div class="logo-text">
                NESTARA
            </div>
</a>
<nav class="nav-links">
<a data-nav="home" href="index.php">
                Home
            </a>
<a data-nav="properties" href="cari-beli.php">
                Cari &amp; Beli Rumah
            </a>
<a data-nav="locations" href="lokasi.php">
                Lokasi
            </a>
<a data-nav="about" href="tentang.php">
                Tentang Kami
            </a>
<a data-nav="contact" href="kontak.php">
                Kontak Kami
            </a>
</nav>
<div class="nav-actions">
<button class="favorite-btn">
                ♡
            </button>
<a class="login-btn" href="login.php">Masuk</a>
</div>
</div>
</header>
<main>
<section class="page-view" id="properties">
<div class="container">
<div class="section-heading">
<div>
<small>
                    Pilihan Kami
                </small>
<h2>
                    Cari &amp; Beli Rumah Impianmu
                </h2>
</div>
<a class="view-all" href="cari-beli.php">
                Lihat Semua →
            </a>
</div>
<div class="property-grid">
<?php foreach($publicProperties as $house): ?>
<div class="property-card" data-property-id="<?=e($house['id'])?>" data-house-name="<?=e($house['name'])?>" data-house-location="<?=e($house['address'])?>" data-house-price="Rp<?=number_format((float)$house['price'],0,',','.')?>" data-house-image="<?=e($house['image'])?>" data-house-bedrooms="<?=e($house['bedrooms'])?>" data-house-bathrooms="<?=e($house['bathrooms'])?>" data-house-building="<?=e($house['area_building'])?> m&sup2;" data-house-land="<?=e($house['area_land'])?> m&sup2;">
<div class="property-image"><img src="<?=e($house['image'] ?: 'Gambar/rumah 1.jpg')?>" alt="<?=e($house['name'])?>"><span class="property-badge"><?=e($house['status'])?></span><button class="property-heart" onclick="favorite(this)" type="button">♡</button></div>
<div class="property-info"><h3><?=e($house['name'])?></h3><div class="location">📍 <?=e($house['address'])?></div><div class="price">Rp<?=number_format((float)$house['price'],0,',','.')?></div><div class="property-details"><span>🛏 <?=e($house['bedrooms'])?> KT</span><span>🚿 <?=e($house['bathrooms'])?> KM</span><span>▱ <?=e($house['area_building'])?> m&sup2;</span></div><button class="property-detail-btn" onclick="openHouseDetail(this)" type="button">Lihat Detail Rumah</button><button class="property-buy-btn" onclick="openTransaction(this)" type="button">Ajukan Pembelian →</button></div>
</div>
<?php endforeach; if(!$publicProperties): ?><p>Properti belum tersedia. Silakan kembali lagi nanti.</p><?php endif; ?>
</div>
</div>
</section>
</main>
<footer>
<div class="container">
<div class="footer-grid">
<div class="footer-brand">
<div class="logo">
<div class="logo-text" style="color:white;">
                        NESTARA
                    </div>
</div>
<p>
                    Membantu kamu menemukan hunian yang
                    nyaman, hangat, dan sesuai dengan
                    cerita hidupmu.
                </p>
</div>
<div>
<div class="footer-title">
                    Navigasi
                </div>
<div class="footer-links">
<a href="index.php">
                        Home
                    </a>
<a href="cari-beli.php">
                        Cari &amp; Beli Rumah
                    </a>
<a href="lokasi.php">
                        Lokasi
                    </a>
<a href="tentang.php">
                        Tentang Kami
                    </a>
<a href="kontak.php">
                        Kontak Kami
                    </a>
</div>
</div>
<div>
<div class="footer-title">
                    Bantuan
                </div>
<div class="footer-links">
<a href="#">
                        FAQ
                    </a>
<a href="kontak.php">
                        Hubungi Kami
                    </a>
<a href="#">
                        Panduan
                    </a>
<a href="#">
                        Privasi
                    </a>
</div>
</div>
<div>
<div class="footer-title">
                    Ikuti Kami
                </div>
<div class="footer-links">
<a href="#">
                        Instagram
                    </a>
<a href="#">
                        Facebook
                    </a>
<a href="#">
                        TikTok
                    </a>
<a href="#">
                        LinkedIn
                    </a>
</div>
</div>
</div>
<div class="copyright">
<span>
                © 2026 NESTARA. All rights reserved.
            </span>
<span>
                Made with ♡ for better living.
            </span>
</div>
</div>
</footer>

<div class="house-detail-overlay" id="houseDetailOverlay" onclick="closeHouseDetailOutside(event)">
  <section class="house-detail-modal" role="dialog" aria-modal="true" aria-labelledby="detailHouseName">
    <button class="house-detail-close" type="button" aria-label="Tutup" onclick="closeHouseDetail()">×</button>
    <img id="detailHouseImage" class="house-detail-image" src="" alt="Foto rumah pilihan" />
    <div class="house-detail-content">
      <small class="detail-eyebrow">INFORMASI PROPERTI</small>
      <h2 id="detailHouseName">Nama Rumah</h2>
      <p id="detailHouseLocation" class="detail-location"></p>
      <div class="detail-price" id="detailHousePrice"></div>
      <p id="detailHouseDescription" class="detail-description"></p>
      <h3>Spesifikasi Rumah</h3>
      <div class="house-spec-grid" id="houseSpecGrid"></div>
      <h3>Ruangan &amp; Fasilitas</h3>
      <div class="house-room-list" id="houseRoomList"></div>
      <p class="detail-disclaimer">Informasi spesifikasi pada website ini merupakan data contoh/demo dan dapat dikonfirmasi kembali kepada admin NESTARA.</p>
      <button class="property-buy-btn detail-buy-btn" id="detailBuyButton" type="button">Ajukan Pembelian →</button>
    </div>
  </section>
</div>

<div class="transaction-overlay" id="transactionOverlay" onclick="closeTransactionOutside(event)">
<div aria-labelledby="transactionTitle" aria-modal="true" class="transaction-modal" role="dialog">
<button aria-label="Tutup" class="transaction-close" onclick="closeTransaction()" type="button">×</button>
<div id="transactionFormView">
<small style="color:#9a7047;font-weight:700;letter-spacing:1px">FORM PEMBELIAN</small>
<h2 id="transactionTitle">Ajukan Pembelian Rumah</h2>
<p class="transaction-intro">Lengkapi data berikut. Tim NESTARA akan menghubungi Anda untuk verifikasi dan penjadwalan konsultasi.</p>
<div class="transaction-property">
<div><strong id="transactionPropertyName">Nama Rumah</strong><span id="transactionPropertyLocation">Lokasi properti</span></div>
<b id="transactionPropertyPrice">Harga</b>
</div>
<form class="transaction-form" method="post" action="submit-inquiry.php">
<input id="transactionHouseName" name="property_name" type="hidden"/><input id="transactionPropertyId" name="property_id" type="hidden"/>
<input id="transactionHousePrice" name="property_price" type="hidden"/>
<div class="transaction-field full"><label for="buyerName">Nama lengkap</label><input name="buyer_name" id="buyerName" placeholder="Masukkan nama lengkap" required="" type="text"/></div>
<div class="transaction-field"><label for="buyerEmail">Email</label><input name="email" id="buyerEmail" placeholder="nama@email.com" required="" type="email"/></div>
<div class="transaction-field"><label for="buyerPhone">Nomor WhatsApp</label><input name="phone" id="buyerPhone" placeholder="08xxxxxxxxxx" required="" type="tel"/></div>
<div class="transaction-field"><label for="paymentMethod">Rencana pembayaran</label><select name="payment_plan" id="paymentMethod" required=""><option value="">Pilih metode</option><option>Cash / Tunai</option><option>KPR (Kredit Pemilikan Rumah)</option><option>Cicilan bertahap</option></select></div>
<div class="transaction-field"><label for="visitDate">Rencana survei rumah</label><input name="survey_date" id="visitDate" type="date"/></div>
<div class="transaction-field full"><label for="buyerMessage">Catatan tambahan (opsional)</label><textarea name="message" id="buyerMessage" placeholder="Tuliskan pertanyaan atau waktu yang diinginkan untuk dihubungi" rows="3"></textarea></div>
<button class="transaction-submit" type="submit">Kirim Pengajuan Pembelian →</button>
<p class="transaction-note">Pengajuan ini belum merupakan transaksi jual beli yang mengikat dan tidak melakukan pembayaran. Harga serta ketersediaan akan dikonfirmasi oleh tim NESTARA.</p>
</form>
</div>
<div class="transaction-success" id="transactionSuccess">
<div class="success-icon">✓</div>
<h3>Pengajuan Berhasil Dikirim!</h3>
<p id="transactionSuccessText">Terima kasih! Admin NESTARA akan segera menghubungi Anda. Jika dalam waktu yang wajar Anda belum dihubungi, silakan laporkan kepada admin NESTARA.</p>
<button onclick="closeTransaction()" type="button">Selesai</button>
</div>
</div>
</div>
<?php if(isset($_GET["sent"])): ?><div class="notice">Pengajuan berhasil dikirim. Tim NESTARA akan menghubungi Anda.</div><?php endif; ?><script src="js/main.js" defer></script>
</body>
</html>