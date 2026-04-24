@echo off
echo ==========================================
echo INSTALADOR DE SINCRONIZACION AUTOMATICA
echo ==========================================
echo.
echo Este script configurara:
echo 1. Sincronizacion automatica de Vicidial cada 60 segundos
echo 2. Sincronizacion automatica de Zoom cada 5 minutos
echo.
echo La sincronizacion se iniciara automaticamente con Windows
echo y seguira corriendo en segundo plano.
echo.
pause

REM Obtener la ruta actual
set SCRIPT_DIR=%~dp0

echo.
echo [1/4] Eliminando tareas existentes (si las hay)...
schtasks /Delete /TN "VicidialSync" /F >nul 2>&1
schtasks /Delete /TN "ZoomSync" /F >nul 2>&1

echo [2/4] Creando tarea de sincronizacion Vicidial (cada 60 segundos)...
schtasks /Create /TN "VicidialSync" /TR "php.exe \"%SCRIPT_DIR%sync_vicidial_api.php\"" /SC MINUTE /MO 1 /ST 00:00 /F /RL HIGHEST
if %ERRORLEVEL% EQU 0 (
    echo     ^[OK^] Tarea Vicidial creada
) else (
    echo     ^[ERROR^] No se pudo crear la tarea Vicidial
)

echo [3/4] Creando tarea de sincronizacion Zoom (cada 5 minutos)...
schtasks /Create /TN "ZoomSync" /TR "php.exe \"%SCRIPT_DIR%sync_zoom.php\"" /SC MINUTE /MO 5 /ST 00:00 /F /RL HIGHEST
if %ERRORLEVEL% EQU 0 (
    echo     ^[OK^] Tarea Zoom creada
) else (
    echo     ^[ERROR^] No se pudo crear la tarea Zoom
)

echo [4/4] Iniciando sincronizaciones...
schtasks /Run /TN "VicidialSync"
schtasks /Run /TN "ZoomSync"

echo.
echo ==========================================
echo INSTALACION COMPLETADA
echo ==========================================
echo.
echo La sincronizacion automatica esta activa:
echo   - Vicidial: cada 60 segundos
echo   - Zoom: cada 5 minutos
echo.
echo Para DETENER la sincronizacion automatica:
echo   Ejecuta: DETENER_SYNC_AUTO.bat
echo.
echo Para INICIAR la sincronizacion automatica:
echo   Ejecuta: INICIAR_SYNC_AUTO.bat
echo.
echo Para usar sincronizacion MANUAL:
echo   Ve al dashboard: http://localhost:8080/dashboard/
echo   Usa los botones: "Sincronizar Vicidial" o "Sincronizar Zoom"
echo.
pause
