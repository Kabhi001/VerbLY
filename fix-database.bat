@echo off
echo ========================================
echo VerbLY Database Fix Script
echo ========================================
echo.
echo STEP 1: Please stop MySQL in XAMPP Control Panel first!
echo Press any key after you've stopped MySQL...
pause

echo.
echo STEP 2: Deleting old database folder...
rmdir /s /q "C:\xampp\mysql\data\verbly"

echo.
echo STEP 3: Please start MySQL in XAMPP Control Panel now!
echo Press any key after MySQL has started...
pause

echo.
echo STEP 4: Creating fresh database...
mysql -u root -e "CREATE DATABASE verbly CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

echo.
echo STEP 5: Running migrations...
cd /d "%~dp0"
php artisan config:clear
php artisan migrate

echo.
echo ========================================
echo Done! Your database should be ready now.
echo ========================================
pause
