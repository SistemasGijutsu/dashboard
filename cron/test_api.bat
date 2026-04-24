@echo off
title Test API Vicidial
color 0A
cls

echo.
echo ========================================
echo   TEST API VICIDIAL
echo ========================================
echo.
echo Probando conexion a la API...
echo.

cd /d "%~dp0"
php test_api.php

echo.
echo ========================================
echo   Presiona cualquier tecla para cerrar
echo ========================================
pause >nul
