@echo off
title Instalacion Dashboard Vicidial
color 0E
cls

echo.
echo ╔═══════════════════════════════════════════════════════════╗
echo ║                                                           ║
echo ║         INSTALACION DASHBOARD VICIDIAL                    ║
echo ║                                                           ║
echo ╚═══════════════════════════════════════════════════════════╝
echo.
echo.

echo [PASO 1/4] Verificando XAMPP y PHP...
echo.

where php >nul 2>nul
if %errorlevel% neq 0 (
    echo ❌ ERROR: PHP no encontrado en el PATH
    echo.
    echo Por favor asegurate de que XAMPP este instalado y:
    echo 1. Abre Panel de Control ^> Sistema ^> Configuracion avanzada
    echo 2. Variables de entorno
    echo 3. Agrega a PATH: C:\xampp\php
    echo.
    pause
    exit /b 1
)

php -v
echo ✓ PHP encontrado
echo.
pause

echo.
echo [PASO 2/4] Verificando MySQL...
echo.

C:\xampp\mysql\bin\mysql.exe --version >nul 2>nul
if %errorlevel% neq 0 (
    echo ❌ ERROR: MySQL no encontrado
    echo Asegurate de que XAMPP este instalado correctamente
    pause
    exit /b 1
)

echo ✓ MySQL encontrado
echo.
pause

echo.
echo [PASO 3/4] Creando base de datos...
echo.

echo Importando schema.sql...
C:\xampp\mysql\bin\mysql.exe -u root -e "source %~dp0database\schema.sql"

if %errorlevel% equ 0 (
    echo ✓ Base de datos creada correctamente
) else (
    echo ⚠ Error al crear la base de datos
    echo Puedes hacerlo manualmente desde phpMyAdmin
)

echo.
pause

echo.
echo [PASO 4/4] Sincronizando agentes desde Vicidial...
echo.
echo Obteniendo agentes en tiempo real desde Vicidial...
echo.

cd /d "%~dp0cron"
php sync_vicidial_api.php

if %errorlevel% equ 0 (
    echo.
    echo ✓ Sincronizacion completada
    echo ✓ Agentes importados desde Vicidial
) else (
    echo.
    echo ⚠ Error en la sincronizacion
    echo   Puedes hacerlo manualmente con: cron\ejecutar_sync.bat
)

cd /d "%~dp0"

echo.
echo.
echo ╔═══════════════════════════════════════════════════════════╗
echo ║                                                           ║
echo ║         ✅ INSTALACION COMPLETADA                         ║
echo ║                                                           ║
echo ╚═══════════════════════════════════════════════════════════╝
echo.
echo.

echo 🎉 SISTEMA LISTO PARA USAR
echo.
echo 1. Abre tu navegador:
echo    👉 http://localhost:8080/dashboard/
echo.
echo 2. (Opcional) Auto-sync continuo:
echo    👉 Doble clic en: cron\ejecutar_sync_continuo.bat
echo.
echo.

pause

echo.
echo ¿Deseas abrir el dashboard ahora? (S/N)
set /p respuesta=

if /i "%respuesta%"=="S" (
    start http://localhost:8080/dashboard/
)

echo.
echo Gracias por usar Dashboard Vicidial!
echo.
pause
