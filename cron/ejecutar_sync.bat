@echo off
title Dashboard Vicidial - Sincronizacion
color 0A

echo.
echo ========================================
echo   DASHBOARD VICIDIAL - SYNC
echo ========================================
echo.
echo Ejecutando sincronizacion...
echo.

cd /d "%~dp0"
php sync_vicidial_api.php

echo.
echo ========================================
echo   Sincronizacion completada
echo ========================================
echo.
echo Presiona cualquier tecla para cerrar...
pause >nul
