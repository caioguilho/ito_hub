@echo off
echo ========================================
echo ITO Hub - Setup Database
echo ========================================
echo.

REM Stop if MySQL not running or credentials wrong
c:\xampp\mysql\bin\mysql -u root -p"" -e "CREATE DATABASE IF NOT EXISTS ito_hub;" 2>"%TEMP%\itohub_mysql_setup_err.txt"
if %errorlevel% neq 0 (
    echo ERRO: MySQL nao encontrado ou senha errada (root/root)
    echo Inicie XAMPP: Apache + MySQL
    pause
    exit /b %errorlevel%
)

c:\xampp\mysql\bin\mysql -u root -p"" ito_hub < "database\schema_fixed.sql"
if %errorlevel% equ 0 (
    echo.
    echo ✅ DB ito_hub criada com sucesso!
    echo   - 10 topicos IoT/Robotica
    echo.
    echo Próximo: Inicie Apache (XAMPP), abra frontend/index.html
    echo Teste: Busque "Arduino" ou chat "oi"
) else (
    echo ERRO no schema.sql
)

pause

