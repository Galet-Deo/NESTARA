// NESTARA - JavaScript utama
// File ini mengatur navigasi sederhana, login/register, favorit, dan pengajuan pembelian.

function openLogin() {
  const overlay = document.getElementById('loginOverlay');
  if (!overlay) return;
  overlay.classList.add('show');
  document.body.style.overflow = 'hidden';
  showLogin();
  setTimeout(() => document.getElementById('loginEmail')?.focus(), 100);
}

function closeLogin() {
  document.getElementById('loginOverlay')?.classList.remove('show');
  document.body.style.overflow = '';
}

function closeLoginOutside(event) {
  if (event.target.id === 'loginOverlay') closeLogin();
}

function handleLogin(event) {
  event.preventDefault();
  const email = document.getElementById('loginEmail').value.trim();
  alert('Form login berhasil diisi untuk ' + email + '. Fitur autentikasi belum terhubung ke database.');
}

function forgotPassword(event) {
  event.preventDefault();
  alert('Fitur reset password akan tersedia setelah NESTARA terhubung ke sistem akun.');
}

function showRegister(event) {
  if (event) event.preventDefault();
  document.getElementById('loginView')?.classList.add('hidden');
  document.getElementById('registerView')?.classList.remove('hidden');
  document.getElementById('registerName')?.focus();
}

function showLogin(event) {
  if (event) event.preventDefault();
  document.getElementById('registerView')?.classList.add('hidden');
  document.getElementById('loginView')?.classList.remove('hidden');
  document.getElementById('loginEmail')?.focus();
}

function handleRegister(event) {
  event.preventDefault();
  const name = document.getElementById('registerName').value.trim();
  const email = document.getElementById('registerEmail').value.trim();
  const password = document.getElementById('registerPassword').value;
  const confirm = document.getElementById('confirmPassword').value;
  if (password !== confirm) {
    alert('Konfirmasi password tidak sama. Silakan periksa kembali.');
    return;
  }
  alert('Pendaftaran demo berhasil diisi, ' + name + ' (' + email + '). Untuk membuat akun sungguhan, hubungkan formulir ini ke backend dan database.');
  document.getElementById('loginEmail').value = email;
  document.getElementById('loginPassword').value = '';
  document.querySelector('#registerView form').reset();
  showLogin();
}

function favorite(button) {
  const isFavorite = button.textContent.includes('♡');
  button.textContent = isFavorite ? '♥' : '♡';
  button.style.color = isFavorite ? '#b56d65' : '';
}

function searchProperty() {
  window.location.href = 'cari-beli.php';
}

function openTransaction(button) {
  const card = button.closest('.property-card');
  if (!card) return;
  const name = card.querySelector('.property-info h3')?.textContent.trim() || 'Nama Rumah';
  const price = card.querySelector('.property-info .price')?.textContent.trim() || 'Harga';
  const location = card.querySelector('.property-info .location')?.textContent.trim() || 'Lokasi properti';
  document.getElementById('transactionPropertyName').textContent = name;
  document.getElementById('transactionPropertyLocation').textContent = location;
  document.getElementById('transactionPropertyPrice').textContent = price;
  document.getElementById('transactionHouseName').value = name;
  document.getElementById('transactionPropertyId').value = card.dataset.propertyId || '';
  document.getElementById('transactionHousePrice').value = price;
  document.getElementById('transactionFormView').style.display = 'block';
  document.getElementById('transactionSuccess').classList.remove('show');
  document.getElementById('transactionOverlay').classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeTransaction() {
  document.getElementById('transactionOverlay')?.classList.remove('show');
  document.body.style.overflow = '';
}

function closeTransactionOutside(event) {
  if (event.target.id === 'transactionOverlay') closeTransaction();
}

function submitTransaction(event) {
  event.preventDefault();
  const buyer = document.getElementById('buyerName').value.trim();
  const house = document.getElementById('transactionHouseName').value;
  const price = document.getElementById('transactionHousePrice').value;
  const method = document.getElementById('paymentMethod').value;
  document.getElementById('transactionSuccessText').textContent =
    'Terima kasih, ' + buyer + '! Pengajuan pembelian ' + house + ' (' + price + ') dengan rencana pembayaran ' + method + ' berhasil dikirim. Admin NESTARA akan segera menghubungi Anda. Jika dalam waktu yang wajar Anda belum dihubungi, silakan laporkan kepada admin NESTARA.';
  document.getElementById('transactionFormView').style.display = 'none';
  document.getElementById('transactionSuccess').classList.add('show');
  event.target.reset();
}

document.addEventListener('keydown', (event) => {
  if (event.key === 'Escape') {
    closeLogin();
    closeTransaction();
    closeHouseDetail();
  }
});

// Tandai menu yang sedang dibuka.
document.addEventListener('DOMContentLoaded', () => {
  const currentPage = document.body.dataset.currentPage;
  document.querySelectorAll('.nav-links [data-nav]').forEach((link) => {
    link.classList.toggle('active', link.dataset.nav === currentPage);
  });
});


// Form autentikasi pada halaman terpisah login.php dan register.php.
function handleStandaloneLogin(event) {
  event.preventDefault();
  const email = document.getElementById('standaloneLoginEmail').value.trim();
  alert('Form login berhasil diisi untuk ' + email + '. Fitur masuk masih demo dan belum terhubung ke database.');
}

function handleStandaloneRegister(event) {
  event.preventDefault();
  const name = document.getElementById('standaloneRegisterName').value.trim();
  const email = document.getElementById('standaloneRegisterEmail').value.trim();
  const password = document.getElementById('standaloneRegisterPassword').value;
  const confirm = document.getElementById('standaloneConfirmPassword').value;
  if (password !== confirm) {
    alert('Konfirmasi password tidak sama. Silakan periksa kembali.');
    document.getElementById('standaloneConfirmPassword').focus();
    return;
  }
  alert('Pendaftaran demo berhasil diisi, ' + name + '! Silakan masuk menggunakan email ' + email + '. Data belum disimpan ke database.');
  window.location.href = 'login.php?email=' + encodeURIComponent(email);
}

document.addEventListener('DOMContentLoaded', () => {
  const emailInput = document.getElementById('standaloneLoginEmail');
  if (emailInput) {
    const params = new URLSearchParams(window.location.search);
    if (params.has('email')) emailInput.value = params.get('email');
  }
});


// Data detail enam rumah (contoh spesifikasi untuk prototipe NESTARA).
const nestaraHouseDetails = [
  { name: 'Rumah Taman Asri', location: 'Lowokwaru, Malang', price: 'Rp850 Juta', image: 'Gambar/rumah 1.jpg' },
  { name: 'Villa Harmoni', location: 'Batu, Jawa Timur', price: 'Rp1,25 Miliar', image: 'Gambar/Rumah 2.jpg' },
  { name: 'Rumah Kayu Senja', location: 'Dau, Malang', price: 'Rp675 Juta', image: 'Gambar/Rumah 3.jpg' },
  { name: 'Casa Verde', location: 'Singosari, Malang', price: 'Rp920 Juta', image: 'Gambar/Rumah 4.jpg' },
  { name: 'Rumah Arunika', location: 'Blimbing, Malang', price: 'Rp780 Juta', image: 'Gambar/Rumah 5.jpg' },
  { name: 'The Forest House', location: 'Junrejo, Batu', price: 'Rp1,65 Miliar', image: 'Gambar/Rumah 6.jpeg' }
];

function openHouseDetail(button) {
  const card = button.closest('.property-card');
  if (!card) return;
  const cards = [...document.querySelectorAll('.property-card')];
  const index = cards.indexOf(card);
  const house = card.dataset.houseName ? { name: card.dataset.houseName, location: card.dataset.houseLocation, price: card.dataset.housePrice, image: card.dataset.houseImage, bedrooms: card.dataset.houseBedrooms, bathrooms: card.dataset.houseBathrooms, building: card.dataset.houseBuilding, land: card.dataset.houseLand, living: 'Ruang keluarga', dining: 'Ruang makan', kitchen: 'Dapur', other: 'Hunian pilihan NESTARA' } : nestaraHouseDetails[index];
  if (!house) return;
  document.getElementById('detailHouseName').textContent = house.name;
  document.getElementById('detailHouseLocation').textContent = '📍 ' + house.location;
  document.getElementById('detailHousePrice').textContent = house.price;
  document.getElementById('detailHouseImage').src = house.image;
  document.getElementById('detailHouseImage').alt = 'Foto ' + house.name;
  document.getElementById('detailHouseDescription').textContent = 'Hunian nyaman dengan tata ruang yang dirancang untuk mendukung aktivitas sehari-hari.';
  const specs = [
    ['Kamar tidur', house.bedrooms + ' kamar'], ['Kamar mandi', house.bathrooms + ' kamar'],
    ['Luas bangunan', house.building], ['Luas tanah', house.land]
  ];
  document.getElementById('houseSpecGrid').innerHTML = specs.map(([label, value]) => `<div class="house-spec"><span>${label}</span><strong>${value}</strong></div>`).join('');
  const rooms = [['Ruang tamu', house.living], ['Ruang makan', house.dining], ['Dapur', house.kitchen], ['Fasilitas tambahan', house.other]];
  document.getElementById('houseRoomList').innerHTML = rooms.map(([label, value]) => `<div class="house-room"><span>✓</span><div><strong>${label}</strong><small>${value}</small></div></div>`).join('');
  document.getElementById('detailBuyButton').onclick = () => {
    closeHouseDetail();
    const buyButton = card.querySelector('.property-buy-btn');
    if (buyButton) openTransaction(buyButton);
  };
  document.getElementById('houseDetailOverlay').classList.add('show');
  document.body.style.overflow = 'hidden';
}

function closeHouseDetail() {
  document.getElementById('houseDetailOverlay')?.classList.remove('show');
  document.body.style.overflow = '';
}

function closeHouseDetailOutside(event) {
  if (event.target.id === 'houseDetailOverlay') closeHouseDetail();
}

/* Formulir lupa password — simulasi antarmuka, belum mengirim email sungguhan. */
function handleForgotPasswordForm(event) {
  event.preventDefault();
  const emailInput = document.getElementById('forgotEmail');
  const email = emailInput ? emailInput.value.trim() : '';
  if (!email) return;

  const emailOutput = document.getElementById('forgotSuccessEmail');
  const formView = document.getElementById('forgotFormView');
  const successView = document.getElementById('forgotSuccessView');

  if (emailOutput) emailOutput.textContent = email;
  if (formView) formView.hidden = true;
  if (successView) successView.hidden = false;
}

/* Konfirmasi kontak menampilkan ringkasan data yang diisi pengguna. */
function handleContactForm(event) {
  event.preventDefault();

  const name = document.getElementById('contactName')?.value.trim() || '';
  const email = document.getElementById('contactEmail')?.value.trim() || '';
  const subject = document.getElementById('contactSubject')?.value || '';

  const nameOutput = document.getElementById('contactSuccessName');
  const emailOutput = document.getElementById('contactSuccessEmail');
  const subjectOutput = document.getElementById('contactSuccessSubject');

  if (nameOutput) nameOutput.textContent = name;
  if (emailOutput) emailOutput.textContent = email;
  if (subjectOutput) subjectOutput.textContent = subject;

  const formView = document.getElementById('contactFormView');
  const successView = document.getElementById('contactSuccess');
  if (formView) formView.hidden = true;
  if (successView) successView.hidden = false;

  event.target.reset();
}
