<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NESTARA — Beranda</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Playfair+Display:wght@500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
</head>
<body data-current-page="home">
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
<section class="hero page-view">
<div class="container">
<div class="hero-box">
<div class="hero-content">
<div class="hero-tag">
                    ✦ Hunian pilihan untuk hidup yang lebih nyaman
                </div>
<h1>
                    Temukan Rumah yang
                    <span>Terasa Seperti Rumah.</span>
</h1>
<p>
                    Temukan hunian nyaman yang sesuai dengan kebutuhan,
                    gaya hidup, dan impianmu. Karena rumah bukan sekadar
                    tempat tinggal, tetapi tempat untuk menciptakan cerita.
                </p>
<div class="hero-buttons">
<button class="primary-btn" onclick="searchProperty()">

                        Jelajahi Rumah →

                    </button>
<button class="secondary-btn" onclick="window.location.href='tentang.php'">

                        Tentang Nestara

                    </button>
</div>
</div>
</div>
</div>
</section>
<section class="page-view">
<div class="container">
<div class="section-heading">
<div>
<small>
                    Jelajahi
                </small>
<h2>
                    Cari Berdasarkan Kebutuhan
                </h2>
</div>
<p>
                Temukan rumah yang sesuai dengan kebutuhan
                dan gaya hidupmu.
            </p>
</div>
<div class="categories">
<div class="category">
<div class="category-icon">
                    🏡
                </div>
<h3>
                    Rumah Keluarga
                </h3>
<p>
                    Hunian luas dan nyaman untuk keluarga.
                </p>
</div>
<div class="category">
<div class="category-icon">
                    🌿
                </div>
<h3>
                    Rumah Minimalis
                </h3>
<p>
                    Desain sederhana dengan suasana tenang.
                </p>
</div>
<div class="category">
<div class="category-icon">
                    🌴
                </div>
<h3>
                    Rumah Tropis
                </h3>
<p>
                    Hunian dengan konsep natural dan terbuka.
                </p>
</div>
<div class="category">
<div class="category-icon">
                    ✨
                </div>
<h3>
                    Rumah Modern
                </h3>
<p>
                    Perpaduan kenyamanan dan desain modern.
                </p>
</div>
</div>
</div>
</section>
<section class="cta page-view">
<div class="container">
<div class="cta-box">
<div class="cta-content">
<h2>
                    Rumah impianmu mungkin
                    lebih dekat dari yang kamu kira.
                </h2>
<p>
                    Mulai pencarianmu hari ini dan temukan
                    tempat yang bisa kamu sebut rumah.
                </p>
</div>
<button class="cta-button" onclick="searchProperty()">

                Mulai Cari &amp; Beli Rumah →

            </button>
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

<script src="js/main.js" defer></script>
</body>
</html>