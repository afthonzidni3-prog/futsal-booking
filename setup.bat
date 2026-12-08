@echo off
:: ============================================================
:: SCRIPT INSTALASI OTOMATIS - Futsal Booking Laravel
:: Jalankan di CMD (bukan PowerShell) sebagai Administrator
:: ============================================================
echo.
echo ========================================
echo   FUTSAL BOOKING - Setup Otomatis
echo ========================================
echo.

:: Pindah ke direktori proyek
cd /d C:\Users\Zydny\.gemini\antigravity\scratch\futsal-booking

:: Buat database MySQL (ganti root password jika perlu)
echo [1/4] Membuat database MySQL...
mysql -u root -e "CREATE DATABASE IF NOT EXISTS futsal_booking CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
if %errorlevel% neq 0 (
    echo ERROR: Gagal konek ke MySQL. Pastikan MySQL berjalan dan password root benar.
    pause
    exit /b
)
echo     OK - Database futsal_booking berhasil dibuat.

:: Jalankan migration
echo.
echo [2/4] Menjalankan migration...
php artisan migrate --force
echo     OK - Tabel berhasil dibuat.

:: Jalankan seeder
echo.
echo [3/4] Mengisi data contoh...
php artisan db:seed --force
echo     OK - Data contoh berhasil diisi.

:: Jalankan server development
echo.
echo [4/4] Menjalankan server...
echo.
echo ========================================
echo   Aplikasi siap! Buka browser:
echo   http://localhost:8000
echo.
echo   Login: admin@futsal.com
echo   Password: password123
echo ========================================
echo.
php artisan serve
