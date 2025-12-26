# Быстрая инструкция по настройке Git и размещению на хостинге

## Шаг 1: Создание Git репозитория на GitHub

1. Перейдите на https://github.com и войдите (или зарегистрируйтесь)
2. Нажмите кнопку "+" в правом верхнем углу → "New repository"
3. Заполните:
   - Repository name: `store-website` (или другое название)
   - Description: "Интернет-магазин электроники - проект для рубежного контроля"
   - Выберите "Public" (чтобы преподаватель мог посмотреть)
   - НЕ ставьте галочки на README, .gitignore, license
4. Нажмите "Create repository"

## Шаг 2: Загрузка кода в GitHub

Откройте PowerShell или Git Bash в папке проекта и выполните:

```bash
cd C:\xampp\htdocs\store_website

# Инициализация Git
git init

# Добавление всех файлов
git add .

# Первый коммит
git commit -m "Initial commit: Store website project"

# Подключение к GitHub (замените YOUR_USERNAME на ваш логин GitHub)
git remote add origin https://github.com/YOUR_USERNAME/store-website.git

# Переименование ветки в main
git branch -M main

# Загрузка на GitHub
git push -u origin main
```

**Если Git не установлен:**
- Скачайте с https://git-scm.com/download/win
- Или используйте GitHub Desktop: https://desktop.github.com/

## Шаг 3: Размещение на бесплатном хостинге

### Вариант A: InfinityFree (рекомендуется)

1. **Регистрация:**
   - https://www.infinityfree.net/
   - Нажмите "Sign Up" → заполните форму
   - Подтвердите email

2. **Создание сайта:**
   - В панели "Client Area" → "Create Account"
   - Выберите бесплатный домен (например: `yourname.infinityfreeapp.com`)
   - Запомните данные для входа

3. **Загрузка файлов через FTP:**
   - В панели найдите "FTP Accounts" → создайте FTP аккаунт
   - Используйте FileZilla (https://filezilla-project.org/):
     - Host: `ftpupload.net` (или другой, указанный в панели)
     - Username: ваш FTP логин
     - Password: ваш FTP пароль
     - Port: 21
   - Подключитесь и загрузите все файлы в папку `htdocs`

4. **Настройка базы данных:**
   - В панели → "MySQL Databases"
   - Создайте новую БД (запомните имя, пользователя, пароль, хост)
   - Нажмите "phpMyAdmin" → выберите вашу БД
   - Вкладка "Импорт" → выберите `database.sql` → "Вперёд"

5. **Обновление config.php:**
   - Через файловый менеджер или FTP откройте `config.php`
   - Замените данные:
     ```php
     define('DB_HOST', 'sqlXXX.infinityfree.com'); // Из панели MySQL
     define('DB_USER', 'epiz_XXXXXX'); // Ваш MySQL пользователь
     define('DB_PASS', 'ваш_пароль'); // Ваш MySQL пароль
     define('DB_NAME', 'epiz_XXXXXX_store'); // Имя вашей БД
     ```

6. **Проверка:**
   - Откройте ваш сайт: `https://yourname.infinityfreeapp.com/store_website/`
   - Должна открыться главная страница

### Вариант B: 000webhost

1. Регистрация: https://www.000webhost.com/
2. Создайте сайт
3. Загрузите файлы через файловый менеджер
4. Создайте БД и импортируйте `database.sql`
5. Обновите `config.php`

## Шаг 4: Что указать в отчете

**Git репозиторий:**
```
https://github.com/ВАШ_USERNAME/store-website
```

**Сайт на хостинге:**
```
https://yourname.infinityfreeapp.com/store_website/
или
https://yourname.000webhostapp.com/
```

**База данных:**
```
MySQL на InfinityFree (или другом хостинге)
Хост: sqlXXX.infinityfree.com
Имя БД: epiz_XXXXXX_store
```

## Полезные ссылки

- GitHub: https://github.com
- InfinityFree: https://www.infinityfree.net/
- 000webhost: https://www.000webhost.com/
- FileZilla: https://filezilla-project.org/
- Git для Windows: https://git-scm.com/download/win

## Альтернатива: GitHub Desktop

Если командная строка сложна, используйте GitHub Desktop:
1. Скачайте: https://desktop.github.com/
2. Войдите в GitHub аккаунт
3. File → Add Local Repository → выберите папку проекта
4. Нажмите "Publish repository"
5. Выберите название и опубликуйте
