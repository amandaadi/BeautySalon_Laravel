@echo off
setlocal
echo ============================================
echo  SETUP BEAUTYSALON LARAVEL
echo ============================================
where php >nul 2>nul
if errorlevel 1 (echo PHP tidak ditemukan. Aktifkan PHP dari Laragon/PATH.& pause& exit /b 1)
where composer >nul 2>nul
if errorlevel 1 (echo Composer tidak ditemukan. Install/aktifkan Composer dari Laragon terlebih dahulu.& pause& exit /b 1)
if not exist .env copy .env.example .env
echo [1/5] Mengunduh dependency Laravel (vendor)...
composer install
if errorlevel 1 (echo Composer install gagal. Periksa koneksi internet dan versi PHP.& pause& exit /b 1)
echo [2/5] Membuat APP_KEY...
php artisan key:generate
echo [3/5] Pastikan database booking_salon sudah dibuat di MySQL.
echo      Edit .env jika username/password MySQL berbeda.
pause
echo [4/5] Menjalankan migration dan data awal...
php artisan migrate --seed
if errorlevel 1 (echo Migration gagal. Pastikan MySQL aktif dan database booking_salon ada.& pause& exit /b 1)
echo [5/5] Setup selesai.
echo Jalankan: php artisan serve
echo Buka: http://127.0.0.1:8000
pause
