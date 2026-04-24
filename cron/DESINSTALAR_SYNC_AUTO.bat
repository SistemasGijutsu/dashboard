@echo off
echo ==========================================
echo DESINSTALAR SINCRONIZACION AUTOMATICA
echo ==========================================
echo.
echo ATENCION: Esto eliminara las tareas programadas
echo pero NO afectara los datos ni la base de datos.
echo.
echo Podras seguir usando sincronizacion manual desde
echo el dashboard: http://localhost:8080/dashboard/
echo.
pause

echo.
echo Eliminando tareas programadas...
schtasks /Delete /TN "VicidialSync" /F
schtasks /Delete /TN "ZoomSync" /F

echo.
echo [OK] Sincronizacion automatica DESINSTALADA
echo.
echo Para volver a instalarla ejecuta: INSTALAR_SYNC_AUTO.bat
echo.
pause
