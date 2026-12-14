# Sistem Pendaftaran Magang BPKAD

Aplikasi web untuk mengelola informasi, pendaftaran, seleksi, dan administrasi peserta magang BPKAD. Situs produksi: [bpkad-magang.erul.my.id](https://bpkad-magang.erul.my.id).

## Fitur

### Untuk pendaftar dan pengunjung

- Melihat informasi program, periode, kuota, prosedur, dokumentasi, dan cerita peserta magang.
- Mengirim pendaftaran magang secara online dan memeriksa status pendaftaran.
- Mengunduh SOP, dokumentasi, dan sertifikat yang tersedia.

### Untuk administrator

- Mengelola periode magang dan kuota pendaftar.
- Meninjau data serta dokumen pendaftar, memperbarui status seleksi, dan mencatat keputusan.
- Mengelola konten situs, dokumentasi, SOP, cerita magang, sertifikat, dan pengaturan institusi.
- Melihat aktivitas admin serta mengekspor laporan ke Excel atau PDF.

Panel admin tersedia di `/admin/login`. Akun admin harus disiapkan secara aman sebelum digunakan; repository ini tidak menyediakan kredensial admin bawaan.

## Teknologi

- PHP 8.3 atau lebih baru dan Laravel 13
- SQLite sebagai konfigurasi database awal (MySQL juga dapat dikonfigurasi)
- Node.js, npm, Vite, dan Tailwind CSS untuk aset frontend
- DomPDF dan PhpSpreadsheet untuk laporan

## Menjalankan secara lokal

Pastikan PHP, Composer, Node.js, dan npm sudah terpasang.

```bash
git clone https://github.com/chaerulwahyuimansyah-cpu/BPKAD-Magang-Web.git
cd BPKAD-Magang-Web
composer install
cp .env.example .env
touch database/database.sqlite
php artisan key:generate
php artisan migrate
npm install --ignore-scripts
npm run build
php artisan serve
```

Buka `http://127.0.0.1:8000`. Untuk memakai MySQL, ubah konfigurasi `DB_*` di `.env` sebelum menjalankan migrasi.

Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah. Jalankan pengujian dengan:

```bash
php artisan test
```

## Penyimpanan dan konfigurasi

- Salin `.env.example` menjadi `.env` dan isi konfigurasi khusus lingkungan lokal atau server.
- Jangan commit `.env`, kredensial, database produksi, log, atau dokumen/unggahan pendaftar.
- File unggahan disimpan di storage aplikasi dan tidak disertakan dalam repository.
