@echo off
cd /d "%~dp0"
where php >nul 2>nul
if errorlevel 1 (
    echo PHP belum tersedia di PATH. Gunakan PHP 8.2 atau lebih baru.
    pause
    exit /b 1
)
if not exist vendor\autoload.php (
    echo Jalankan composer install terlebih dahulu.
    pause
    exit /b 1
)
if not exist .env (
    echo Salin .env.example ke .env dan ikuti README.md terlebih dahulu.
    pause
    exit /b 1
)
echo Pastikan MySQL di XAMPP sudah aktif.
echo Buka http://127.0.0.1:8017 di browser setelah server siap.
php artisan serve --host=127.0.0.1 --port=8017 --no-reload
pause
