@echo off
chcp 65001 >nul
title Instalacion - Sistema de Bautismos Parroquial
cd /d "%~dp0"

echo ============================================================
echo    INSTALACION (solo la primera vez o despues de actualizar)
echo    Requiere internet y tener Composer y Node.js instalados.
echo ============================================================
echo.

where composer >nul 2>nul || (echo [ERROR] No se encontro Composer. & pause & exit /b 1)
where npm >nul 2>nul || (echo [ERROR] No se encontro Node.js / npm. & pause & exit /b 1)

echo [1/4] Instalando dependencias de PHP...
call composer install --no-dev --optimize-autoloader --no-interaction || goto error

echo [2/4] Instalando dependencias de estilos...
call npm install --no-audit --no-fund || goto error

echo [3/4] Compilando estilos y scripts...
call npm run build || goto error

echo [4/4] Preparando configuracion y base de datos...
if not exist ".env" (
    copy /y ".env.example" ".env" >nul
    php artisan key:generate --force || goto error
)
if not exist "database\database.sqlite" type nul > "database\database.sqlite"
php artisan migrate --force --seed || goto error

echo.
echo Instalacion terminada. Ahora puede usar "iniciar-sistema.bat".
pause
exit /b 0

:error
echo.
echo [ERROR] La instalacion no se completo. Revise los mensajes anteriores.
pause
exit /b 1
