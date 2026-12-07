@echo off
set PHP83=C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe
if not exist "%PHP83%" (
  echo PHP 8.3 not found at %PHP83%
  echo Install/enable PHP 8.3 in Laragon, then update this file.
  exit /b 1
)
cd /d "%~dp0"
start "" powershell -NoProfile -WindowStyle Hidden -Command "Start-Sleep 2; Start-Process chrome 'http://127.0.0.1:8000'"
"%PHP83%" artisan serve %*
