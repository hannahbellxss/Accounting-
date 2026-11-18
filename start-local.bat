@echo off
cd /d "%~dp0"
"C:\laragon\bin\php\php-8.3.30-Win32-vs16-x64\php.exe" -c "%~dp0.php-local.ini" -S 127.0.0.1:8000 "%~dp0.local-router.php"
