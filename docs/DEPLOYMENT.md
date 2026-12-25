# Deployment Quin Salon (Cloudflare + Render + TiDB + R2)

Arsitektur produksi yang direkomendasikan:

```
Pengunjung
   │  HTTPS
   ▼
Cloudflare (DNS, SSL, cache aset statis, WAF/rate limit)
   │  HTTPS (origin)
   ▼
Render Web Service (Docker, PHP 8.3 + Apache)
   │                    │
   ▼                    ▼
TiDB Cloud (MySQL)    Cloudflare R2 (gambar katalog)
```

Cloudflare bukan runtime aplikasi. Cloudflare menangani domain, SSL, cache, dan proteksi; aplikasi Laravel berjalan di Render (atau host Docker lain seperti Koyeb/Railway). Database production memakai TiDB Cloud, gambar memakai R2.

---

## 1. Siapkan TiDB Cloud

1. Buat cluster **TiDB Cloud Serverless** (region Singapore agar dekat dengan pengguna Indonesia).
2. Buka **Connect** dan catat:
   - Host: `xxx.tidbcloud.com`
   - Port: `4000`
   - Database: `quin_salon`
   - User: `xxxx.root`
3. Unduh sertifikat CA dari dialog koneksi (TiDB memakai Let's Encrypt `isrgrootx1.pem`). Salin ke `storage/certs/isrgrootx1.pem` di repo (sudah disediakan) atau simpan sebagai secret dan set path-nya di `DB_SSL_CA`.
4. Buat database `quin_salon` melalui SQL Editor atau `CREATE DATABASE quin_salon;`.
5. Siapkan environment:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=xxx.tidbcloud.com
   DB_PORT=4000
   DB_DATABASE=quin_salon
   DB_USERNAME=xxxx.root
   DB_PASSWORD=********
   DB_SSL_CA=/var/www/html/storage/certs/isrgrootx1.pem
   DB_SSL_VERIFY_SERVER_CERT=true
   ```

Catatan: TiDB Serverless membatasi koneksi; aplikasi ini hanya memakai koneksi web biasa (tanpa queue worker permanen), sehingga aman di paket gratis.

---

## 2. Siapkan Cloudflare R2

1. Buat bucket `quin-salon` (region **APAC**).
2. Buat **R2 API Token** dengan permission *Object Read & Write* untuk bucket tersebut.
3. Aktifkan **Public access** lewat custom domain, misal `cdn.quinsalon.com` (butuh domain yang sudah aktif di Cloudflare), atau gunakan `pub-xxxx.r2.dev` untuk uji coba.
4. Set environment:
   ```env
   FILESYSTEM_DISK=public
   ITEM_IMAGES_DISK=s3
   ITEM_IMAGE_BASE_URL=https://cdn.quinsalon.com/img_item_upload

   AWS_ACCESS_KEY_ID=xxxxxxxx
   AWS_SECRET_ACCESS_KEY=xxxxxxxx
   AWS_DEFAULT_REGION=auto
   AWS_BUCKET=quin-salon
   AWS_ENDPOINT=https://<account_id>.r2.cloudflarestorage.com
   AWS_USE_PATH_STYLE_ENDPOINT=false
   AWS_URL=https://cdn.quinsalon.com/img_item_upload
   ```
   `ITEM_IMAGE_BASE_URL` dipakai untuk membentuk URL gambar (`{base}/{nama-file}`). Upload baru otomatis dikirim ke R2. Gambar lama di `public/img_item_upload` diunggah sekali dengan:
   ```bash
   php artisan images:push
   ```
   (set `PUSH_IMAGES=true` pada Render untuk menjalankannya saat boot pertama, lalu kembalikan ke `false`).

> Jika belum ingin memakai R2, set `ITEM_IMAGES_DISK=` (kosong). Gambar disimpan di `public/img_item_upload`, tetapi pada Render filesystem bersifat **ephemeral** sehingga gambar hilang saat redeploy.

---

## 3. Deploy ke Render (Docker)

Repo sudah menyertakan `Dockerfile`, `docker/entrypoint.sh`, dan `render.yaml`.

1. Push repo ke GitHub.
2. Di Render: **New → Web Service → Build from a Dockerfile** (atau gunakan Blueprint `render.yaml`).
3. Health check path: `/up`.
4. Isi environment (lihat daftar di bawah). Minimal:
   ```env
   APP_ENV=production
   APP_DEBUG=false
   APP_KEY=base64:...            # php artisan key:generate --show
   APP_URL=https://quinsalon.com
   APP_ENFORCE_CANONICAL_URL=true
   APP_TIMEZONE=Asia/Jakarta
   LOG_CHANNEL=stderr

   SESSION_DRIVER=database
   SESSION_SECURE_COOKIE=true
   CACHE_STORE=database
   QUEUE_CONNECTION=database

   SEED_ADMIN_PASSWORD=********
   RUN_MIGRATIONS=true
   # SEED_DATABASE=true hanya untuk boot pertama (seed data contoh)
   # PUSH_IMAGES=true hanya sekali untuk mengunggah gambar lama ke R2
   ```

### Perintah deploy / maintenance

Docker entrypoint otomatis menjalankan:

```bash
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan migrate --force
```

Seeder manual (sekali saja, dari Shell Render):

```bash
php artisan migrate --force
php artisan db:seed --force     # Role, admin, settings, kategori, item, varian, paket contoh
```

Akun admin awal: `admin@quinsalon.com` dengan password dari `SEED_ADMIN_PASSWORD`. **Ganti password setelah login pertama** (menu Pengguna).

---

## 4. Domain & Cloudflare

1. Tambahkan domain ke Cloudflare (nameserver Cloudflare).
2. Buat record:
   - `A/AAAA` atau `CNAME` `@` → hostname Render (`quin-salon.onrender.com`), **Proxied** (awan oranye).
   - `CNAME` `www` → `quinsalon.com`, Proxied.
   - `CNAME` `cdn` → R2 public hostname, Proxied.
3. SSL/TLS mode: **Full (strict)**. Render menyediakan sertifikat valid untuk domain kustom.
4. Aktifkan **Always Use HTTPS** dan **Automatic HTTPS Rewrites**.
5. Cache rules yang disarankan:
   - Cache **Everything** untuk `cdn.quinsalon.com/*` (R2).
   - Cache aset statis: `/assets/*`, `/img_item_upload/*`, `/favicon.*` → Edge TTL 1 bulan.
   - **Bypass cache** untuk `/admin/*`, `/login`, `/forgot-password`, `/up`, dan semua request non-GET.
6. Jangan aktifkan "Rocket Loader" pada halaman admin karena dapat mengganggu skrip Alpine/Bootstrap.

Agar `APP_URL` konsisten, set `APP_ENFORCE_CANONICAL_URL=true` sehingga request yang datang dengan host lain dialihkan ke domain kanonis (penting untuk session & CSRF di belakang proxy Cloudflare).

---

## 5. Checklist setelah deploy

- [ ] `https://domain/` tampil normal dan navigasi kategori muncul.
- [ ] Detail item menampilkan tombol **Sewa** yang membuka WhatsApp dengan pesan berisi nama item, harga, link, dan foto.
- [ ] `https://domain/admin/login` bisa login dengan akun admin.
- [ ] Ganti `SEED_ADMIN_PASSWORD`/password admin.
- [ ] Atur nomor WhatsApp, nama admin, alamat, jam buka, dan template pesan di **Pengaturan Situs**.
- [ ] Upload gambar melalui admin → cek URL mengarah ke `cdn.quinsalon.com`.
- [ ] `https://domain/up` mengembalikan 200.
- [ ] `APP_DEBUG=false`, `SESSION_SECURE_COOKIE=true`, `APP_ENV=production`.
- [ ] Hapus/rotasi kredensial sementara (R2 token, TiDB password) bila pernah ditulis di log.

---

## 6. Troubleshooting

| Gejala | Penyebab umum | Solusi |
| --- | --- | --- |
| 500 saat boot | `APP_KEY` kosong / storage tidak writable | Set `APP_KEY`, cek permission `storage` & `bootstrap/cache` |
| `SQLSTATE[HY000] [2002]` | Host/port TiDB salah | Port TiDB Serverless `4000`, host `*.tidbcloud.com` |
| Error SSL database | `DB_SSL_CA` tidak ada | Pastikan file CA ada di path tersebut, atau set `DB_SSL_VERIFY_SERVER_CERT=false` untuk uji awal |
| Gambar 404 setelah redeploy | Masih menyimpan di filesystem lokal | Aktifkan R2 (`ITEM_IMAGES_DISK=s3`) lalu `php artisan images:push` |
| Tombol Sewa tidak muncul | Nomor WhatsApp kosong | Isi di **Pengaturan Situs** |
| Redirect loop Cloudflare | SSL mode "Flexible" | Ubah ke **Full (strict)** |
| Session/CSRF sering expired | `APP_URL` beda dengan domain yang dibuka | Samakan `APP_URL`, aktifkan canonical URL |

---

## 7. Alternatif host

Selain Render, image Docker yang sama dapat dijalankan di Koyeb, Railway, Fly.io, atau VPS dengan Docker. Yang wajib tersedia: PHP 8.2+ dengan ekstensi `pdo_mysql` dan `gd` (WebP), Apache/Nginx dengan document root `public/`, serta environment variabel di atas. Untuk VPS, tambahkan cron `php artisan schedule:run` bila kelak memakai scheduler.
