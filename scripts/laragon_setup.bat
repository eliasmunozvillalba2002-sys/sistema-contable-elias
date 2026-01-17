@echo off
REM Script de ayuda para ejecutar comandos comunes en Laragon desde la raíz del proyecto.
REM Si tu PHP no está en PATH, define la variable de entorno PHP_EXE antes de ejecutar el script:
REM set PHP_EXE=C:\laragon\bin\php\php-8.1.18\php.exe

if defined PHP_EXE (
  set "PHPCMD=%PHP_EXE%"
) else (
  set "PHPCMD=php"
)

echo Usando PHP: %PHPCMD%

echo 1/7 -> Migraciones
%PHPCMD% artisan migrate --force
echo 2/7 -> Crear enlace storage
%PHPCMD% artisan storage:link
echo 3/7 -> Lista de rutas (filtradas por configuracion)
%PHPCMD% artisan route:list --name=configuracion
echo 4/7 -> Limpiar caches
%PHPCMD% artisan config:clear
%PHPCMD% artisan cache:clear
composer dump-autoload
echo 5/7 -> Instalar assets (puedes omitir si ya instalaste)
if exist package.json (
  npm install
  echo 6/7 -> Compilar assets (dev)
  npm run dev
) else (
  echo package.json no encontrado, saltando npm install
)
echo 7/7 -> Comprobación final de git (opcional)
REM Descomenta las siguientes líneas si quieres hacer commit automático (asegúrate de revisar cambios primero)
REM git add .
REM git commit -m "Feat: configuración CRUD y formulario institucional"
REM git push origin HEAD
echo Script finalizado. Revisa la salida anterior para errores.
pause
