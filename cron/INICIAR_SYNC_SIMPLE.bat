@echo off
echo ==========================================
echo INICIANDO SINCRONIZACION AUTOMATICA
echo ==========================================
echo.
echo Se abrira una ventana con la sincronizacion activa.
echo NO CIERRES esa ventana para que siga funcionando.
echo.
echo Presiona cualquier tecla para iniciar...
pause >nul

start "Dashboard Sync" cmd /k "cd /d %~dp0 && SYNC_AUTO_SIMPLE.bat"

echo.
echo [OK] Sincronizacion iniciada en una ventana separada
echo.
echo Para DETENER: Ejecuta DETENER_SYNC_SIMPLE.bat
echo              o cierra la ventana "Dashboard Sync"
echo.
pause
