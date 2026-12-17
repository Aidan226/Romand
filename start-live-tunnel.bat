@echo off
title Rom and nd Shade Studio - Live HTTPS Tunnel
echo ========================================================
echo   Starting Rom and nd Shade Studio - Live Public HTTPS Tunnel
echo ========================================================
echo.
echo [1/2] Make sure your Laravel server is running in another window:
echo       php artisan serve --port=8000
echo.
echo [2/2] Connecting to Cloudflare Tunnel (via HTTP/2 TCP)...
echo.
echo IMPORTANT: KEEP THIS WINDOW OPEN! If you close this window, the link stops.
echo.
"%~dp0cloudflared.exe" tunnel --protocol http2 --url http://127.0.0.1:8000
pause
