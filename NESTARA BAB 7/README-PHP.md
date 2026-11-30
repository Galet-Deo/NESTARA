# NESTARA PHP + MySQL

Website NESTARA tetap memakai identitas dan aset project sebelumnya. Halaman publik kini berakhiran .php; pengelolaan properti, pelanggan, pengajuan pembelian, dan pesan kontak memakai MySQL.

## Menjalankan dengan XAMPP

1. Salin folder project ke htdocs (atau arahkan virtual host Apache ke folder ini).
2. Jalankan Apache dan MySQL.
3. Buka phpMyAdmin, impor file database/schema.sql. File ini membuat database nestara, tabel admin/properti/pelanggan/pengajuan/pesan, dan data awal enam properti.
4. Jika konfigurasi MySQL berbeda, atur variabel lingkungan NESTARA_DB_HOST, NESTARA_DB_NAME, NESTARA_DB_USER, dan NESTARA_DB_PASS. Default lokal: 127.0.0.1, nestara, root, tanpa password.
5. Buka http://localhost/NESTARA/ (sesuaikan dengan nama folder).
6. Buka http://localhost/NESTARA/admin/. Saat pertama kali, buat akun administrator dengan password minimal 10 karakter. Setelah akun dibuat, halaman tersebut berubah menjadi form masuk.

## Isi panel admin

Dashboard mengambil total properti, pelanggan terdaftar, pengajuan aktif, pesan baru, dan daftar pengajuan terbaru dari MySQL. Admin dapat mencari dan mengelola properti, memperbarui status pengajuan dan pesan, melihat riwayat, menghapus pelanggan, serta mengubah akun administrator.

Katalog rumah, registrasi pelanggan, pengajuan pembelian, dan formulir kontak juga terhubung ke tabel database. Password pelanggan dan admin disimpan menggunakan password_hash().

## Tabel

- admins: akun panel admin.
- properties: katalog rumah NESTARA.
- customers: akun pelanggan.
- inquiries: pengajuan pembelian dan survei.
- contact_messages: pesan dari halaman kontak.

Pastikan ekstensi PDO MySQL aktif di PHP.

