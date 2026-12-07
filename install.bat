@echo off
REM Membuat proyek Laravel baru + memasang kode Antrean Puskesmas (Windows)
setlocal
set NAME=antrean-puskesmas
if not "%~1"=="" set NAME=%~1
set HERE=%~dp0

cd /d "%HERE%.."
call composer create-project laravel/laravel %NAME% || goto :err
cd %NAME%

call composer require inertiajs/inertia-laravel || goto :err
call npm install || goto :err
call npm install vue @inertiajs/vue3 @vitejs/plugin-vue || goto :err
call npm install -D tailwindcss @tailwindcss/vite || goto :err

xcopy /E /Y /I /Q "%HERE%kode\*" . || goto :err
echo.>> .env
echo APP_TIMEZONE=Asia/Jakarta>> .env

call php artisan migrate:fresh --seed --force || goto :err
echo.
echo Selesai. Jalankan:  cd %NAME%  lalu  composer run dev  (buka http://localhost:8000)
goto :eof

:err
echo Terjadi kesalahan, periksa pesan di atas.
exit /b 1
