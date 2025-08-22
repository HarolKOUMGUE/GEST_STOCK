@echo off
set db_user=root
set db_pass=
set db_name=gest_stock
set backup_dir=C:\xampp\htdocs\GEST_STOCK\backups

REM Crée le dossier de sauvegarde s'il n'existe pas
if not exist "%backup_dir%" mkdir "%backup_dir%"

REM Date au format YYYY-MM-DD
set date=%date:~6,4%-%date:~3,2%-%date:~0,2%

REM Chemin vers mysqldump
set mysqldump="C:\xampp\mysql\bin\mysqldump.exe"

REM Sauvegarde
%mysqldump% -u%db_user% -p%db_pass% --databases %db_name% > "%backup_dir%\%db_name%_%date%.sql"