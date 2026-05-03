@echo off
echo ========================================
echo Installation Portail Client Sage
echo ========================================
echo.

echo [1/7] Installation des dependances PHP...
call composer install
if %errorlevel% neq 0 (
    echo ERREUR: Installation composer echouee
    pause
    exit /b 1
)
echo.

echo [2/7] Installation des dependances JavaScript...
call npm install
if %errorlevel% neq 0 (
    echo ERREUR: Installation npm echouee
    pause
    exit /b 1
)
echo.

echo [3/7] Generation de la cle d'application...
php artisan key:generate
echo.

echo [4/7] Execution des migrations...
echo ATTENTION: Assurez-vous que la base MySQL 'portail_sage_client' existe !
echo.
pause
php artisan migrate
if %errorlevel% neq 0 (
    echo ERREUR: Migrations echouees
    echo Verifiez votre configuration MySQL dans .env
    pause
    exit /b 1
)
echo.

echo [5/7] Creation des utilisateurs de test...
php artisan db:seed --class=UserSeeder
echo.

echo [6/7] Generation de la documentation Swagger...
php artisan l5-swagger:generate
echo.

echo [7/7] Compilation des assets...
call npm run build
echo.

echo ========================================
echo Installation terminee avec succes !
echo ========================================
echo.
echo Comptes crees :
echo - Admin: admin@portail-sage.com / admin123
echo - Client: client@test.com / client123
echo.
echo Pour demarrer le serveur :
echo   php artisan serve
echo.
echo Puis acceder a :
echo   http://127.0.0.1:8000
echo   http://127.0.0.1:8000/api/documentation
echo.
pause
