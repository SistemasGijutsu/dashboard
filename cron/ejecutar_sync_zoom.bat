@echo off
echo ==========================================
echo SINCRONIZACION DE ZOOM
echo ==========================================
echo.

cd /d "%~dp0"
php sync_zoom.php

echo.
echo Presiona cualquier tecla para salir...
pause > nul
