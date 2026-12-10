# Deployment TEMPO

Domain: https://tempo.awicode.com/

Repository: https://github.com/AzizWira/TEMPO

## Struktur hosting

- `~/apps/tempo/releases/<timestamp>-<commit>/`: source Laravel dan dependensi produksi untuk satu release.
- `~/apps/tempo/shared/.env`: konfigurasi produksi, izin file 600. Tidak masuk Git.
- `~/apps/tempo/shared/storage/`: session, log, dan cache file yang dipertahankan antar-release.
- `~/apps/tempo/current`: symlink menuju release aktif.
- `~/domains/tempo.awicode.com/public_html`: symlink menuju folder `public` release aktif. Source aplikasi dan `.env` berada di luar document root.
- `~/apps/tempo/backups/public_html-<release>/`: document root sebelumnya, dipertahankan untuk rollback.

## Konfigurasi produksi

Gunakan PHP 8.2 atau lebih baru, MySQL/MariaDB, dan Composer. Set `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://tempo.awicode.com`, `APP_TIMEZONE=Asia/Jakarta`, `APP_LOCALE=id`, `DB_CONNECTION=mysql`, dan kredensial database hosting di `.env` server. Gunakan session/cache berbasis file, cookie session HTTPS, serta nama cookie khusus `tempo_session`. APP_KEY dibuat satu kali dan dipertahankan saat update.

SSH key dan password database tidak disimpan di repository. Gunakan kredensial SSH yang sudah dikonfigurasi di komputer pengelola. Tidak diperlukan npm/Vite; semua aset tampilan sudah berada di `public`.

Karena shared hosting membatasi `proc_open`, pemasangan Composer memakai `--no-scripts`, lalu `php artisan package:discover` dijalankan langsung. Script deployment tidak mengubah pembatasan fungsi PHP pada hosting.

`.htaccess` memakai `RewriteBase /` agar URL Laravel tetap bekerja ketika document root berupa symlink. Direktori induk release memiliki izin traversal 755; shared `.env` tetap berizin 600 dan berada di direktori privat.

## Rilis

1. Jalankan pengujian lokal: `php artisan test` dan `composer validate`.
2. Commit dan push perubahan ke GitHub.
3. Buat archive dari commit tersebut dengan `git archive --format=tar.gz`.
4. Buat release ID berbentuk `YYYYMMDDTHHMMSSZ-<8 digit commit>`, lalu unggah archive ke `~/apps/tempo/uploads/<release-id>.tar.gz` melalui SCP.
5. Pada instalasi pertama, siapkan `~/apps/tempo/shared/.env` secara privat dengan kredensial hosting.
6. Jalankan script `scripts/deploy-hostinger.sh` pada server melalui Bash, dengan release ID sebagai argumen. Script memasang dependensi tanpa paket pengembangan, menjalankan migration, melakukan seeding hanya jika tabel pengguna kosong, membangun cache Laravel, dan mengaktifkan document root baru.
7. Periksa `/`, `/login`, `/up`, login kedua role, akses ke edukasi dan detail karyawan, serta pastikan `/.env` tidak dapat diunduh.

Seeder tidak dijalankan otomatis jika sudah ada pengguna, sehingga isian demo yang disimpan tidak tertimpa. Untuk menambah contoh kehadiran sampai tanggal terbaru, jalankan `php artisan db:seed --force` secara sengaja dari release aktif.

## Rollback

Document root sebelumnya tersedia di folder backup yang dicetak script. Untuk rollback source, arahkan kembali symlink `public_html` ke folder publik release sebelumnya. Jika backup awal berupa direktori halaman bawaan, pindahkan symlink release yang gagal ke lokasi nonpublik lalu kembalikan direktori backup itu sebagai `public_html`. Pertahankan `.env` dan shared storage. Perubahan skema database tidak otomatis dibatalkan; tinjau migration sebelum rollback database.

## Akun demo

Gunakan akun Karyawan dan Supervisor yang tercantum di README. Situs ini merupakan demo tugas magang dengan data contoh, bukan sistem absensi resmi.
