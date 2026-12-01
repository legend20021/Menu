@echo off
setlocal
cd /d "%~dp0"
set "PHP=C:\xampp\php\php.exe"
set "XAMPP_CONTROL=C:\xampp\xampp-control.exe"

if not exist "%PHP%" (
  echo No se encontro PHP en %PHP%.
  echo Ajusta la ruta de PHP en este archivo si XAMPP esta instalado en otra ubicacion.
  pause
  exit /b 1
)

if exist "%XAMPP_CONTROL%" start "" "%XAMPP_CONTROL%"

echo Inicia MySQL desde XAMPP. Para una instalacion nueva, crea primero la base mesa_dorada.
echo Si aun no instalaste, configura config.local.php antes de ejecutar setup.php.
choice /C SR /N /M "S = preparar tablas y datos de ejemplo; R = iniciar sin repetir la instalacion: "
if errorlevel 2 goto start_server

echo.
echo Preparando las tablas y datos de ejemplo...
"%PHP%" "%~dp0setup.php"
if errorlevel 1 (
  echo No se pudo preparar la base. Revisa config.local.php y XAMPP.
  pause
  exit /b 1
)

:start_server
echo.
echo Iniciando la plataforma MENU en http://127.0.0.1:8080/
"%PHP%" -S 127.0.0.1:8080 -t "%~dp0"
