@echo off
title BTW Inventory System - LIVE
cd /d "C:\path\to\your\project"
echo Starting Four Square Inventory System...
start http://127.0.0.1:8000
php artisan serve
pause