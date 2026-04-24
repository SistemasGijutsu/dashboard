@echo off
echo ==========================================
echo INICIAR SINCRONIZACION AUTOMATICA
echo ==========================================
echo.

echo Habilitando tareas programadas...
schtasks /Change /TN "VicidialSync" /ENABLE
if %ERRORLEVEL% EQU 0 (
    echo [OK] Tarea Vicidial habilitada
) else (
    echo [ERROR] No existe la tarea. Ejecuta INSTALAR_SYNC_AUTO.bat primero
    pause
    exit
)

schtasks /Change /TN "ZoomSync" /ENABLE
if %ERRORLEVEL% EQU 0 (
    echo [OK] Tarea Zoom habilitada
) else (
    echo [ERROR] No existe la tarea. Ejecuta INSTALAR_SYNC_AUTO.bat primero
    pause
    exit
)

echo.
echo Iniciando sincronizaciones...
schtasks /Run /TN "VicidialSync"
schtasks /Run /TN "ZoomSync"

echo.
echo [OK] Sincronizacion automatica INICIADA
echo.
echo Estado actual:
schtasks /Query /TN "VicidialSync" /FO LIST | findstr "Estado"
schtasks /Query /TN "ZoomSync" /FO LIST | findstr "Estado"
echo.
echo Para DETENER ejecuta: DETENER_SYNC_AUTO.bat
echo.
pause
