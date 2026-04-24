@echo off
echo ==========================================
echo ESTADO DE SINCRONIZACION AUTOMATICA
echo ==========================================
echo.

echo Buscando tareas programadas...
echo.

schtasks /Query /TN "VicidialSync" >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo [Vicidial Sync]
    schtasks /Query /TN "VicidialSync" /FO LIST | findstr /C:"Estado" /C:"Ultima"
    echo.
) else (
    echo [Vicidial Sync] NO INSTALADA
    echo.
)

schtasks /Query /TN "ZoomSync" >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo [Zoom Sync]
    schtasks /Query /TN "ZoomSync" /FO LIST | findstr /C:"Estado" /C:"Ultima"
    echo.
) else (
    echo [Zoom Sync] NO INSTALADA
    echo.
)

echo ==========================================
echo.
echo Comandos disponibles:
echo   INSTALAR_SYNC_AUTO.bat  - Instalar sincronizacion
echo   INICIAR_SYNC_AUTO.bat   - Iniciar sincronizacion
echo   DETENER_SYNC_AUTO.bat   - Detener sincronizacion
echo.
echo Dashboard manual: http://localhost:8080/dashboard/
echo.
pause
