# TEMPO

Demo web tugas magang untuk membangun kebiasaan tepat waktu melalui edukasi regulasi diri. Dibuat dengan Laravel 12, Blade, MySQL/MariaDB, CSS dan JavaScript lokal. Desain responsif mengacu pada referensi klien, dengan tujuh ilustrasi berbeda. Tidak membutuhkan npm/Vite untuk menjalankan tampilan.

## Akun demo

| Peran | Email | Kata sandi |
| --- | --- | --- |
| Karyawan / Sarah | karyawan@tempo.test | Tempo123! |
| Supervisor / Raka | supervisor@tempo.test | Tempo123! |

Tombol pilihan peran pada login hanya mengisi kredensial; pengguna tetap harus menekan Masuk. Akun tambahan untuk data tim: andi@tempo.test, nadia@tempo.test, bima@tempo.test, dewi@tempo.test, dengan kata sandi yang sama.

## Menjalankan pada komputer ini

1. Nyalakan **MySQL** di XAMPP. Apache tidak diperlukan jika menggunakan server Artisan.
2. Buka terminal di folder `tempo`.
3. Jalankan `php artisan serve --host=127.0.0.1 --port=8017 --no-reload`, atau klik dua kali `start-demo.bat`.
4. Buka <http://127.0.0.1:8017>.

Koneksi lokal sudah disiapkan di `.env`: MySQL XAMPP port 3306, database `tempo_demo`. File `.env` bersifat lokal dan tidak dimasukkan ke paket source. Zona waktu aplikasi adalah WIB (`Asia/Jakarta`), bisa diubah melalui `APP_TIMEZONE`.

## Instalasi di komputer lain

Prasyarat: PHP 8.2 atau lebih baru, Composer, dan MySQL/MariaDB. Aktifkan ekstensi PHP `pdo_mysql`, `mbstring`, `openssl`, `fileinfo`, `xml`, `ctype`, `tokenizer`, dan `curl`. Ekstensi `pdo_sqlite` diperlukan untuk tes otomatis yang memakai database sementara.

1. Ekstrak paket source, lalu buka terminal di folder proyek.
2. Jalankan `composer install`.
3. Salin `.env.example` ke `.env`.
4. Buat database kosong melalui phpMyAdmin atau SQL:

```sql
CREATE DATABASE tempo_demo CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

5. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` di `.env` dengan MySQL setempat. Contoh disiapkan untuk XAMPP lokal.
6. Jalankan:

```sh
php artisan key:generate
php artisan migrate --seed
php artisan serve --host=127.0.0.1 --port=8017 --no-reload
```

7. Buka <http://127.0.0.1:8017> dan coba kedua akun demo.

Jika `.env` diubah setelah aplikasi dijalankan, gunakan `php artisan config:clear` dan jalankan kembali server. Gunakan `composer run dev` sebagai alternatif perintah server. Semua gambar, font, ikon, CSS, dan JavaScript dilayani secara lokal; internet dibutuhkan untuk memasang dependensi Composer pertama kali, bukan untuk membuka tampilan demo.

## Fitur Karyawan

- Beranda: ringkasan target, persiapan, progres, dan tautan cepat.
- Edukasi lengkap lima materi: pentingnya tepat waktu, regulasi diri, forethought, performance, self-reflection. Tiap materi memiliki ilustrasi, penjelasan, contoh, pertanyaan refleksi, dan penanda sudah dibaca yang tersimpan di database.
- Target kedatangan: pilihan 07.30, 07.45, dan 08.00, dengan jam kerja demo mulai 08.00. Waktu persiapan 5–180 menit mencakup persiapan dan perjalanan.
- Pengingat di dalam web: muncul pada waktu target dikurangi waktu persiapan, selama halaman terbuka. Tersedia tombol Coba tampilan pengingat. Tidak menggunakan push notification/email dan tidak berjalan ketika web ditutup.
- Checklist harian: empat persiapan yang bisa dicentang, disimpan, dan dikosongkan kembali.
- Progres mingguan dan bulanan: ringkasan, grafik status harian, dan riwayat kehadiran menggunakan data contoh.
- Evaluasi diri: kendala utama, konsistensi 1–5, catatan refleksi, dan riwayat. Satu evaluasi per minggu, dapat diperbarui.
- Rencana perbaikan: pilih langkah konkret dan catatan khusus; satu rencana per minggu, dapat diperbarui.
- Profil: lihat identitas dan ubah nama.

## Fitur Supervisor

- Dashboard jumlah karyawan, statistik ketepatan waktu, jumlah evaluasi, serta grafik harian.
- Cari karyawan berdasarkan nama atau ID.
- Lihat detail riwayat kehadiran, progres baca materi, evaluasi, dan rencana perbaikan.
- Akses baca saja. Route server menolak akses tulis ke fitur Karyawan, termasuk jika URL diketik langsung.

## Data demo dan batas cakupan

Seeder menyediakan lima karyawan dan satu Supervisor, catatan absensi pada hari kerja selama sekitar lima minggu hingga hari seeding, dua materi awal yang ditandai dibaca, serta contoh evaluasi/rencana minggu sebelumnya. Data ini adalah simulasi, bukan data absensi resmi atau data karyawan sungguhan.

Persentase tepat waktu = jumlah catatan tepat waktu / seluruh catatan dalam periode, termasuk tidak hadir, dikali 100. Keterlambatan pada contoh data ditentukan berdasarkan target 07.45 yang tersimpan pada setiap catatan. Mengubah target pribadi tidak mengubah riwayat absensi. Grafik individu menunjukkan kategori status, bukan persentase per hari; grafik Supervisor menunjukkan persentase tim per hari.

Paket demo dua role ini tidak mencakup Admin/HRD, pendaftaran mandiri, OTP email, impor Excel, absensi langsung, atau push notification. Pengaturan dan isian disimpan di database MySQL. Penanda notifikasi yang sudah tampil memakai localStorage browser agar pengingat yang sama tidak muncul berulang pada hari tersebut.

`php artisan db:seed` dapat dipakai untuk menambahkan contoh data sampai tanggal hari ini; catatan yang sudah ada tidak dihapus atau ditimpa. Tidak ada tombol reset database pada UI. Login memakai password hash, session, CSRF pada form, validasi server, pembatasan percobaan login, dan pembatasan akses berdasarkan role.

## Pengujian

```sh
php artisan test
php artisan view:cache
```

Pengujian menggunakan SQLite in-memory melalui `phpunit.xml`, terpisah dari MySQL demo. Meliputi login/logout, render halaman dan lima materi, batas role, privasi antarkaryawan, validasi target dan formulir, penyimpanan/pembaruan mingguan, checklist kosong, pembacaan data oleh Supervisor, pencegahan HTML aktif dalam catatan, dan statistik. Pemeriksaan browser juga dilakukan pada desktop 1440px dan HP 390px.

## Letak kode

- `routes/web.php`: semua route aplikasi.
- `app/Http/Controllers`: autentikasi, halaman Karyawan, dan Supervisor.
- `app/Support/Tempo.php`: isi edukasi, pilihan target, checklist, dan statistik.
- `database/migrations`: struktur MySQL.
- `database/seeders/DatabaseSeeder.php`: akun dan data contoh.
- `resources/views`: layout dan halaman Blade.
- `public/css/tempo.css`, `public/js/tempo.js`: tampilan dan interaksi browser.
- `public/images`: tujuh ilustrasi WebP.
- `public/fonts`: font Plus Jakarta Sans lokal beserta lisensinya.
- `docs/illustrations.md`: aset, penggunaan, dan prompt Imagegen.

Data lokal, cache, session, log, dan `.env` tidak dimasukkan ke paket source. Paket dapat dipasang ulang melalui Composer dan migration/seeder.
