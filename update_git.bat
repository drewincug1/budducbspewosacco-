@echo off
setlocal

:: Configuration
set BRANCH=master
set INTERVAL=3600

:loop
echo ========================================
echo [%DATE% %TIME%] Starting Git Auto-Update
echo ========================================

:: Check for changes
git status --porcelain | findstr /R "^" >nul
if %errorlevel% neq 0 (
    echo No changes detected. Skipping commit.
) else (
    echo Changes detected. Adding and committing...
    git add .
    git commit -m "Auto-update: %DATE% %TIME%"
    
    echo Pushing to remote...
    git push origin %BRANCH%
)

echo.
echo [%DATE% %TIME%] Next update in 1 hour.
timeout /t %INTERVAL% /nobreak
goto loop
