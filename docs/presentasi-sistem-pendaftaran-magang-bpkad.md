# Bahan Presentasi — Sistem Pendaftaran Magang BPKAD

**Tanggal presentasi:** 14 Desember 2026  
**Domain:** https://bpkad-magang.erul.my.id  
**Path proyek:** `/var/lib/vz/magang-bpkad`  
**Status analisis:** Ditinjau dari konfigurasi domain, route, controller, service, model, migration, tampilan, dan test yang ada. Permintaan HEAD ke situs pada 13 Desember 2026 menerima HTTP 200.

## Ringkasan untuk pembuka

> Sistem Pendaftaran Magang BPKAD menyediakan informasi dan pendaftaran magang secara daring. Calon peserta mengisi data, memilih periode, dan mengunggah surat pengantar PDF. Admin memeriksa berkas dan data, mengelola kuota per periode, memutuskan status pendaftaran, dan membuat laporan. Pendaftar dapat mengecek status menggunakan nomor registrasi dan NIM/NIS.

## Tujuan dan pengguna

- **Calon peserta:** membaca informasi dan persyaratan, melihat periode serta kuota, mendaftar, memperoleh nomor registrasi, dan mengecek status.
- **Admin:** melihat ringkasan pendaftar, mengelola data dan periode, memverifikasi dokumen, memproses seleksi, menjaga kuota, mengelola konten situs, serta membuat laporan.

Aplikasi berbasis web dan halaman publik dapat diakses tanpa login. Fitur administrasi diletakkan di bawah `/admin` dan dilindungi autentikasi guard admin.

## Alur pendaftaran

```text
Calon peserta membuka informasi dan periode
                      ↓
Mengisi identitas, instansi, jurusan, kontak, alamat, motivasi
                      ↓
Memilih periode dan mengunggah surat pengantar PDF
                      ↓
Server memeriksa input, periode aktif/terbuka, duplikasi, dan kuota
                      ↓
Nomor registrasi dibuat; pendaftaran berstatus MENUNGGU
                      ↓
Admin memverifikasi dokumen dan meninjau pendaftar
       ↙             ↓               ↘
DITERIMA       PERLU_PERBAIKAN       DITOLAK
       ↓
Setelah kegiatan, admin dapat menandai SELESAI
                      ↓
Pendaftar memeriksa status memakai nomor registrasi + NIM/NIS
```

Status yang dipakai: **MENUNGGU**, **DITERIMA**, **DITOLAK**, **PERLU_PERBAIKAN**, dan **SELESAI**. Peserta diterima dan selesai tetap dihitung mengisi kuota. Jika peserta diterima kemudian ditolak, kuota tersedia kembali. Permintaan perbaikan tidak mengisi kuota.

## Fungsi halaman publik

- **Beranda (`/`):** informasi utama, periode magang dan ringkasan kuota; periode yang sedang membuka pendaftaran diprioritaskan sebagai periode unggulan.
- **Informasi (`/informasi`):** konten institusi dan galeri foto terbaru (hingga delapan foto yang tersedia).
- **Kuota (`/kuota`):** periode aktif/nonaktif, jadwal pendaftaran, kuota serta jumlah terpakai/tersedia.
- **Pendaftaran (`/pendaftaran`):** formulir calon peserta dan unggahan surat pengantar.
- **Konfirmasi berhasil:** menampilkan nomor registrasi setelah pendaftaran berhasil pada sesi yang sama.
- **Cek pendaftaran (`/cek-pendaftaran`):** mencari pendaftaran dengan pasangan nomor registrasi dan NIM/NIS.

### Validasi pendaftaran yang dikonfirmasi di kode

- Nama, identitas/NIM/NIS, institusi, jurusan, email, WhatsApp, alamat, periode, motivasi dan dokumen wajib diisi.
- Motivasi minimal 30 karakter; WhatsApp harus mengikuti format nomor Indonesia yang ditentukan aplikasi.
- Surat pengantar harus PDF valid dan ukuran maksimal 5 MB.
- Periode harus aktif dan masih dalam jendela pendaftaran; pendaftaran duplikat pada periode yang sama ditolak.
- Ada honeypot untuk menolak pengiriman spam dan pembatasan frekuensi pada endpoint pendaftaran serta cek status.
- Nomor registrasi dibuat berurutan menggunakan tabel sequence dan transaksi database.

## Fungsi panel admin

| Modul | Fungsi |
|---|---|
| Dashboard | Ringkasan total pendaftar berdasarkan status, termasuk perlu perbaikan. |
| Pendaftar | Daftar, filter, pencarian, pengurutan, CRUD, detail, dan unduh surat pengantar. Admin dapat menerima, menolak, meminta perbaikan, atau menandai peserta selesai. |
| Seleksi | Antrean pendaftar menunggu dan perlu perbaikan, dilengkapi hitungan per status. |
| Verifikasi dokumen | Melihat/unduh berkas dan mencatat verifikasi admin. Penyajian dokumen melalui endpoint admin terautentikasi. |
| Periode | Membuat, mengubah, dan menghapus periode; mengatur rentang tanggal, kuota, serta status aktif. Kuota tidak boleh diturunkan di bawah peserta yang sudah diterima/selesai. |
| Laporan | Rekap pendaftar menurut periode/status, pencarian, instansi, dan rentang tanggal; ekspor PDF, Excel, serta tampilan cetak. |
| Konten dan media | Memperbarui konten situs dan mengelola gambar. Penghapusan media yang masih dirujuk konten dicegah. |
| Pengaturan | Mengubah informasi institusi serta akun admin. Perubahan kata sandi memerlukan kata sandi saat ini. |
| Aktivitas | Melihat log aksi administrasi, termasuk keputusan pendaftar dan verifikasi dokumen. |

Keputusan penerimaan memeriksa kuota di dalam transaksi dan mengunci baris periode. Perubahan status menyimpan admin dan waktu perubahan; aksi penting direkam dalam activity log.

## Arsitektur dan teknologi

- **Path deployment:** `/var/lib/vz/magang-bpkad`; document root Nginx: `/var/lib/vz/magang-bpkad/public`.
- **Rute domain:** Cloudflare Tunnel mengarahkan hostname ke `127.0.0.1:8107`; Nginx melayani hostname tersebut pada port lokal 8107.
- **Aplikasi:** Laravel 13 (`composer.json`), PHP minimal `^8.3`, Blade, Vite, Tailwind CSS.
- **Data:** Eloquent dan migration untuk admin, periode, sequence nomor registrasi, pendaftar, konten, pengaturan, dan activity log.
- **Laporan:** Dompdf untuk PDF dan PhpSpreadsheet untuk Excel.
- **Berkas:** surat pengantar disimpan pada disk privat `local`; foto situs disimpan pada disk `public`.

## Saran demo presentasi (5–7 menit)

1. Tampilkan beranda publik dan periode/kuota yang terlihat.
2. Tunjukkan halaman informasi dan persyaratan pendaftaran.
3. Peragakan formulir memakai data contoh dan berkas PDF contoh; jangan kirim pendaftaran nyata tanpa koordinasi.
4. Tunjukkan halaman berhasil dan nomor registrasi pada contoh yang sudah disiapkan.
5. Buka cek status dengan nomor registrasi dan NIM/NIS data demo.
6. Masuk panel admin demo: antrean seleksi, verifikasi dokumen, keputusan status, dan kuota periode.
7. Tutup dengan filter laporan dan pilihan ekspor.

Sebelum demo, pastikan data serta akun demo tersedia dan isi halaman sesuai informasi resmi. Jangan tampilkan data pribadi pendaftar nyata di layar atau rekaman.

## Batas verifikasi dan hal untuk dikonfirmasi

- Domain mengembalikan HTTP 200, tetapi ini hanya memastikan halaman publik merespons saat diperiksa; tidak membuktikan setiap alur admin, unggahan, ekspor, atau integrasi bekerja di produksi.
- Test otomatis yang tersedia mencakup autentikasi admin, pendaftaran, validasi berkas, cek status, kuota, transisi status, konten, dan ekspor. Dokumen ini tidak menjalankan ulang test tersebut.
- Pastikan periode, kuota, persyaratan, kontak, akun demo, dan status pendaftaran yang ditampilkan sesuai keputusan operasional sebelum dipresentasikan.
- Jangan menyebut “seleksi otomatis”; aplikasi menyediakan proses administrasi/keputusan oleh admin dan mencegah penerimaan melampaui kuota.
- Nomor registrasi dan NIM/NIS sama-sama diminta untuk cek status. Tetap perlakukan keduanya sebagai data pribadi dan jangan gunakan data nyata saat demo.

## Rujukan kode

- Mapping hostname dan upstream: `/etc/cloudflared/config.yml`; Nginx: `/etc/nginx/sites-available/bpkad-magang.erul.my.id`.
- Route publik/admin: `routes/web.php`.
- Pendaftaran dan cek status: `app/Http/Controllers/RegistrationController.php`, `app/Services/RegistrationService.php`.
- Nomor registrasi: `app/Services/RegistrationNumberGenerator.php`.
- Aturan kuota dan keputusan: `app/Services/QuotaService.php`.
- Periode, applicant, isi situs: `app/Models/InternshipPeriod.php`, `app/Models/Applicant.php`, `app/Models/WebsiteContent.php`.
- Laporan: `app/Http/Controllers/Admin/ReportController.php`.
- Test yang tersedia: `tests/Feature/RegistrationTest.php`, `tests/Feature/QuotaAndApplicantTest.php`, `tests/Feature/AdminDashboardTest.php`, `tests/Feature/AdminAuthenticationTest.php`.
