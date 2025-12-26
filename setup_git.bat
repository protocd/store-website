@echo off
echo ========================================
echo Настройка Git репозитория для проекта
echo ========================================
echo.

REM Проверка наличия Git
git --version >nul 2>&1
if errorlevel 1 (
    echo ОШИБКА: Git не установлен!
    echo Скачайте Git с https://git-scm.com/download/win
    echo Или используйте GitHub Desktop: https://desktop.github.com/
    pause
    exit /b 1
)

echo Git найден!
echo.

REM Инициализация репозитория
if not exist .git (
    echo Инициализация Git репозитория...
    git init
    echo Готово!
) else (
    echo Git репозиторий уже инициализирован.
)
echo.

REM Добавление файлов
echo Добавление файлов в репозиторий...
git add .
echo Готово!
echo.

REM Первый коммит
echo Создание первого коммита...
git commit -m "Initial commit: Store website project" 2>nul
if errorlevel 1 (
    echo Внимание: Возможно, нет изменений для коммита.
) else (
    echo Коммит создан успешно!
)
echo.

echo ========================================
echo Следующие шаги:
echo ========================================
echo 1. Создайте репозиторий на GitHub.com
echo 2. Выполните команды:
echo    git remote add origin https://github.com/ВАШ_USERNAME/store-website.git
echo    git branch -M main
echo    git push -u origin main
echo.
echo Или используйте GitHub Desktop для загрузки.
echo.
pause
