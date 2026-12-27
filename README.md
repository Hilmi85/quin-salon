# Quin Salon

Aplikasi **katalog dan pemesanan via WhatsApp** untuk Quin Salon: persewaan pakaian adat, pakaian karnaval, aksesoris, jasa rias, serta jasa lainnya.

Pengunjung tidak perlu membuat akun. Mereka langsung melihat informasi persewaan, menelusuri katalog per kategori, membuka detail item/paket, lalu menekan tombol **Sewa** yang membuka WhatsApp admin dengan pesan otomatis berisi nama item, harga, link produk, gambar, dan pertanyaan ketersediaan.

## Fitur

### Pengunjung (tanpa login)

- Halaman beranda berisi informasi penting persewaan: jam operasional, lokasi, alur sewa, kategori layanan, item pilihan, dan paket bundling.
- Navbar dinamis berisi menu per kategori (Baju Adat, Baju Karnaval, Aksesoris, Jasa Rias, Jasa Lainnya) yang dikelola admin.
- Katalog dengan pencarian kata kunci, filter kategori/jenis, dan pengurutan harga/nama.
- Halaman detail item: gambar, harga, satuan harga, tema/adat, peruntukan, deskripsi/informasi kebutuhan, tabel varian (ukuran, warna, harga, stok), dan item terkait.
- Halaman detail paket bundling beserta daftar komponen item.
- Tombol **Sewa** → `https://wa.me/<nomor admin>?text=...` dengan pesan otomatis (template dapat diubah admin).
- Meta Open Graph (judul, deskripsi, gambar) agar link produk tampil rapi saat dibagikan.

### Admin (login email + password)

- Dashboard ringkasan katalog dan peringatan bila nomor WhatsApp belum diatur.
- CRUD Kategori (slug, urutan, tampil di navbar, aktif/nonaktif).
- CRUD Item (kategori, jenis item, harga, satuan harga, tema/adat, peruntukan, deskripsi, gambar dengan optimasi WebP, urutan, status).
- CRUD Varian Item (ukuran, warna, harga, stok, status).
- CRUD Paket Bundling beserta komponen dan jumlahnya.
- Pengaturan Situs: identitas, kontak/WhatsApp, media sosial, konten beranda, dan template pesan WhatsApp (item, paket, umum).
- Manajemen Pengguna admin dan Role.
- Lupa password / reset password via email.

## Teknologi

- **Laravel 12** (PHP 8.2+), Blade, Bootstrap 5 & Font Awesome (aset lokal untuk halaman publik).
- **TiDB Cloud** (kompatibel MySQL) untuk database production, MySQL/MariaDB untuk lokal.
- **Cloudflare R2** (S3-compatible) untuk penyimpanan gambar production; lokal memakai `public/img_item_upload`.
- **Cloudflare** sebagai DNS, CDN, SSL, dan proteksi di depan aplikasi.
- **Docker** (PHP 8.3 + Apache) untuk deploy ke Render/Koyeb/VPS.

