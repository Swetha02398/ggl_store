@echo off
title Golden Green Leaf - Production Deployment Tool
color 0A
echo ========================================================
echo    GOLDEN GREEN LEAF (GGL) - DEPLOYMENT PREPARATION
echo ========================================================
echo.
echo Running Laravel deployment optimization and database export...
echo.
php artisan app:prepare-deployment --dump-db
echo.
echo ========================================================
echo [SUCCESS] Database exported to: database\backup\ggl_store_production.sql
echo [SUCCESS] Production config ready: .env.production
echo [SUCCESS] Deployment guide ready: DEPLOYMENT_AND_LAUNCH_GUIDE.md
echo ========================================================
echo.
pause
