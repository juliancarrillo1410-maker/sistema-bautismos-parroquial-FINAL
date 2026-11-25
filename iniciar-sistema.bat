@echo off
chcp 65001 >nul
title Sistema de Bautismos Parroquial
cd /d "%~dp0"

echo ============================================================
echo    SISTEMA DE BAUTISMOS PARROQUIAL
echo ============================================================
echo.

rem ---- 1. Buscar PHP (instalado en el PATH o dentro de Laragon) ----
set "PHP=php"
where php >nul 2>nul
if errorlevel 1 (
    set "PHP="
    for /d %%D in ("C:\laragon\bin\php\php-8*") do if exist "%%D\php.exe" set "PHP=%%D\php.exe"
)
if not defined PHP (
    echo [ERROR] No se encontro PHP en esta computadora.
    echo Instale Laragon o PHP 8.3 o superior. Consulte el archivo README.md.
    echo.
    pause
    exit /b 1
)

"%PHP%" -r "exit(version_compare(PHP_VERSION, '8.3.0', '>=') ? 0 : 1);"
if errorlevel 1 (
    echo [ERROR] Se necesita PHP 8.3 o superior. Version encontrada:
    "%PHP%" -v
    pause
    exit /b 1
)

rem Comprueba las extensiones con PHP mismo (findstr no es confiable con la salida de PHP).
"%PHP%" -r "$f = []; foreach (['pdo_sqlite', 'sqlite3', 'fileinfo', 'mbstring', 'openssl'] as $e) { if (!extension_loaded($e)) { $f[] = $e; } } if ($f) { echo '[ERROR] Faltan extensiones de PHP: ', implode(', ', $f), PHP_EOL; exit(1); }"
if errorlevel 1 (
    echo En Laragon: menu PHP ^> Extensions, y marquelas. Consulte el README.md.
    echo PHP usado: "%PHP%"
    pause
    exit /b 1
)

if not exist "vendor\autoload.php" (
    echo [ERROR] Faltan las dependencias del sistema ^(carpeta vendor^).
    echo Ejecute primero "instalar.bat".
    pause
    exit /b 1
)
if not exist "public\build\manifest.json" (
    echo [ERROR] Faltan los estilos compilados ^(carpeta public\build^).
    echo Ejecute primero "instalar.bat".
    pause
    exit /b 1
)

rem ---- 2. Preparar configuracion y base de datos la primera vez ----
if not exist ".env" (
    echo Creando la configuracion inicial...
    copy /y ".env.example" ".env" >nul
    "%PHP%" artisan key:generate --force >nul
)

if not exist "database\database.sqlite" (
    echo Creando la base de datos...
    type nul > "database\database.sqlite"
)

rem Aplica cambios pendientes de la base de datos (no borra informacion).
"%PHP%" artisan migrate --force --seed >nul
if errorlevel 1 (
    echo [ERROR] No se pudo preparar la base de datos. Revise storage\logs\laravel.log
    pause
    exit /b 1
)

rem ---- 3. Iniciar el servidor solo para esta computadora ----
echo.
echo  El sistema esta funcionando en:  http://127.0.0.1:8000
echo.
echo  * NO CIERRE ESTA VENTANA mientras utilice el sistema.
echo  * Para DETENER el sistema, cierre esta ventana
echo    ^(o pulse Ctrl + C y responda S^).
echo.
echo ============================================================

start "" /min cmd /c "timeout /t 2 /nobreak >nul & start "" http://127.0.0.1:8000"
"%PHP%" artisan serve --host=127.0.0.1 --port=8000 --no-reload

echo.
echo El sistema se detuvo. Si fue por un error, revise si el puerto 8000 esta ocupado.
pause
