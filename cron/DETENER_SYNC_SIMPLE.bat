@echo off
echo ==========================================
echo DETENER SINCRONIZACION AUTOMATICA
echo ==========================================
echo.
echo Buscando ventanas de sincronizacion...

taskkill /FI "WINDOWTITLE eq Dashboard Sync*" /F >nul 2>&1

if %ERRORLEVEL% EQU 0 (
    echo [OK] Sincronizacion detenida
) else (
    echo [INFO] No se encontraron ventanas de sincronizacion activas
)

echo.
echo Para volver a iniciarla: INICIAR_SYNC_SIMPLE.bat
echo.
pause
