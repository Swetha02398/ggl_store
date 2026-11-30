@echo off
title Golden Green Leaf - Cloudflare Tunnel
cd /d "%~dp0"

echo ========================================================
echo       GOLDEN GREEN LEAF - CLOUDFLARE TUNNEL
echo ========================================================
echo.

set CLOUDFLARED="C:\Program Files (x86)\cloudflared\cloudflared.exe"

if not exist %CLOUDFLARED% (
    echo [ERROR] cloudflared.exe not found at %CLOUDFLARED%!
    pause
    exit /b 1
)

echo [*] Make sure XAMPP Apache is running on port 80.
echo [*] Starting Cloudflare Tunnel on http://localhost:80 (HTTP/2 stable protocol)...
echo.

%CLOUDFLARED% tunnel --protocol http2 --url http://localhost:80
pause
