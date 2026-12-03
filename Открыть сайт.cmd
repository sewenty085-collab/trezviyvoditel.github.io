@echo off
setlocal
cd /d "%~dp0"
node "%~dp0private\preview.mjs" --open
if errorlevel 1 pause
