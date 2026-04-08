@echo off
TIMEOUT /T 1 /NOBREAK > nul
wampmanager.exe -quit -id={wampserver64}
TIMEOUT /T 5 /NOBREAK > nul
wampmanager.exe
exit
