# HSEO — Website Training K3/HSE

CodeIgniter 3.1.13 · PHP 7.4 · MySQL 8 (port 3310) · frontend CSS/JS custom (`assets/hseo`) · admin Tabler (CDN).

## Menjalankan
1. Pastikan Apache + MySQL XAMPP aktif. Vhost `hseo.local:8000` sudah ada di `apache/conf/extra/httpd-vhosts.conf` (hosts: `127.0.0.1 hseo.local`).
2. Database `web_training` (kredensial di `application/config/database.php`). Urutan impor:
   1. `database/gakeslab.sql`
   2. `database/training.sql`
   3. `php database/install_v2.php`  ← kolom harga/batch, tabel pendaftaran/testimoni/banner/statistik + data contoh (aman diulang)
3. `base_url` kini otomatis dari host (tidak perlu diubah).
4. Buka `http://hseo.local:8000/`.

## Admin
- Login lewat `/Auth` → langsung ke `/Admin/Panel`.
- Menu: Pelatihan, Kategori, Jadwal/Batch, FAQ, Pendaftar (status + export CSV), Banner & Promo, Testimoni, Statistik. Modul lama (berita, agenda, dll.) tetap di `/Admin/Dashboard`.
- Ganti password admin bawaan (`administrator`) segera.

## Penyesuaian
- Warna/tipografi: variabel `:root` di `assets/hseo/css/hseo.css`.
- Layout publik: `application/views/layouts/hseo_{header,footer,breadcrumb}.php` (file `*_medicate.php` hanya meneruskan ke sini).
- Gambar pelatihan: `uploads/img/training/` (JPG/PNG/WebP ≤ 2 MB, nama diacak).
- Filter jadwal: kategori + kolom `sertifikasi` pelatihan (Kemnaker RI / BNSP / Offshore, isi bebas).
- Harga: normal + early bird (berlaku sampai tanggal tertentu); batch bisa override harga.
- Pendaftaran: `/daftar` (multi-step) → tabel `tab_pendaftaran`; kuota batch dihitung dari jumlah peserta non-batal.

## Catatan
- Notifikasi email/WhatsApp otomatis dan pembayaran online belum ada (tombol WhatsApp admin membuka wa.me).
- CSRF CodeIgniter masih nonaktif (`csrf_protection = FALSE`, karena form legacy); aksi hapus admin hanya via POST.
- Halaman lama (berita, artikel, agenda, galeri, produk, anggota) memakai layout baru tetapi isi bodynya masih markup lama.
