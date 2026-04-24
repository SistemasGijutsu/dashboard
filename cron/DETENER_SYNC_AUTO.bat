@echo off
echo ==========================================
echo DETENER SINCRONIZACION AUTOMATICA
echo ==========================================
echo.

echo Deteniendo tareas programadas...
schtasks /End /TN "VicidialSync" >nul 2>&1
schtasks /End /TN "ZoomSync" >nul 2>&1

echo Deshabilitando tareas...
schtasks /Change /TN "VicidialSync" /DISABLE >nul 2>&1
schtasks /Change /TN "ZoomSync" /DISABLE >nul 2>&1

echo.
echo [OK] Sincronizacion automatica DETENIDA
echo.
echo Para volver a iniciarla ejecuta: INICIAR_SYNC_AUTO.bat
echo.
echo Puedes seguir usando la sincronizacion MANUAL desde:
echo http://localhost:8080/dashboard/
echo.
pause
