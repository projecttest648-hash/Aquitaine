@echo off
setlocal
cd /d "%~dp0"

set "PHP_EXE=C:\laragon\bin\php\php-8.5.4-Win32-vs17-x64\php.exe"
set "CHROME_EXE=C:\Program Files\Google\Chrome\Application\chrome.exe"

if not exist "%PHP_EXE%" (
    echo PHP not found: %PHP_EXE%
    exit /b 1
)

if /I "%~1"=="serve" (
    set "PORT=8000"
    if not "%~2"=="" set "PORT=%~2"
    start "" "%CHROME_EXE%" "http://127.0.0.1:%PORT%"
    "%PHP_EXE%" artisan serve --host=0.0.0.0 --port=%PORT%
    exit /b %ERRORLEVEL%
)

"%PHP_EXE%" artisan %*
exit /b %ERRORLEVEL%
