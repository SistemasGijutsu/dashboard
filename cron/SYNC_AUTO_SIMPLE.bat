@echo off
title SINCRONIZACION AUTOMATICA - Vicidial + Zoom
color 0A
echo ==========================================
echo   SINCRONIZACION AUTOMATICA ACTIVA
echo ==========================================
echo.
echo Presiona Ctrl+C para detener
echo.
echo Iniciando en 3 segundos...
timeout /t 3 /nobreak >nul

:LOOP

echo.
echo ========== %date% %time% ==========

REM Sincronizar Vicidial
echo [VICIDIAL] Sincronizando...
php "%~dp0sync_vicidial_api.php"
if %ERRORLEVEL% EQU 0 (
    echo [VICIDIAL] OK
) else (
    echo [VICIDIAL] ERROR
)

REM Cada 5 ciclos, sincronizar Zoom tambien (5 minutos)
set /a COUNTER=%COUNTER%+1
if %COUNTER% GEQ 5 (
    echo [ZOOM] Sincronizando...
    php "%~dp0sync_zoom.php"
    if %ERRORLEVEL% EQU 0 (
        echo [ZOOM] OK
    ) else (
        echo [ZOOM] ERROR
    )
    set COUNTER=0
)

echo Esperando 60 segundos...
timeout /t 60 /nobreak >nul

goto LOOP
