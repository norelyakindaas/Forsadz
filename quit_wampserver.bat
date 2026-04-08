@echo off
net stop wampapache64
net stop wampmysqld64
net stop wampmariadb64
TIMEOUT /T 1 /NOBREAK > nul
wampmanager.exe -quit -id={wampserver64}
exit
