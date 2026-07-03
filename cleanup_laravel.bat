@echo off
echo ============================================
echo   Hapus Folder Laravel dari native-clone
echo ============================================
echo.
echo Direktori yang akan dihapus:
echo   app, bootstrap, config, database, public
echo   resources, routes, storage, tests, vendor
echo   html_views
echo.
echo File yang akan dihapus:
echo   artisan, composer.json, composer.lock
echo   package.json, vite.config.js, phpunit.xml
echo   test.html, .editorconfig, .env.example
echo   .gitattributes
echo.
set /p confirm="Lanjutkan? (y/n): "
if /i "%confirm%" neq "y" (
    echo Dibatalkan.
    pause
    exit /b
)

echo.
echo Menghapus direktori...
if exist "app"        rmdir /s /q "app"        && echo [OK] app
if exist "bootstrap"  rmdir /s /q "bootstrap"  && echo [OK] bootstrap
if exist "config"     rmdir /s /q "config"     && echo [OK] config
if exist "database"   rmdir /s /q "database"   && echo [OK] database
if exist "public"     rmdir /s /q "public"     && echo [OK] public
if exist "resources"  rmdir /s /q "resources"  && echo [OK] resources
if exist "routes"     rmdir /s /q "routes"     && echo [OK] routes
if exist "storage"    rmdir /s /q "storage"    && echo [OK] storage
if exist "tests"      rmdir /s /q "tests"      && echo [OK] tests
if exist "vendor"     rmdir /s /q "vendor"     && echo [OK] vendor
if exist "html_views" rmdir /s /q "html_views" && echo [OK] html_views

echo.
echo Menghapus file...
if exist "artisan"         del /f "artisan"         && echo [OK] artisan
if exist "composer.json"   del /f "composer.json"   && echo [OK] composer.json
if exist "composer.lock"   del /f "composer.lock"   && echo [OK] composer.lock
if exist "package.json"    del /f "package.json"    && echo [OK] package.json
if exist "vite.config.js"  del /f "vite.config.js"  && echo [OK] vite.config.js
if exist "phpunit.xml"     del /f "phpunit.xml"     && echo [OK] phpunit.xml
if exist "test.html"       del /f "test.html"       && echo [OK] test.html
if exist ".editorconfig"   del /f ".editorconfig"   && echo [OK] .editorconfig
if exist ".env.example"    del /f ".env.example"    && echo [OK] .env.example
if exist ".gitattributes"  del /f ".gitattributes"  && echo [OK] .gitattributes

echo.
echo ============================================
echo   Selesai! Struktur PHP Native bersih.
echo ============================================
echo.
echo Yang tersisa di folder ini:
dir /b
echo.
pause
