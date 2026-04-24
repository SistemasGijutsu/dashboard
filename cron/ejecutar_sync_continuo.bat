@echo off
title Dashboard Vicidial - Sincronizacion Continua
color 0B

echo.
echo ========================================
echo   DASHBOARD VICIDIAL
echo   Sincronizacion Automatica
echo ========================================
echo.
echo Ejecutando cada 60 segundos...
echo Presiona CTRL+C para detener
echo.

cd /d "%~dp0"

:loop
echo.
echo [%date% %time%] Sincronizando...
php sync_vicidial_api.php
echo.
echo Esperando 60 segundos...
timeout /t 60 /nobreak
goto loop
