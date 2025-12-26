# Инструкция по размещению сайта на хостинге

## Вариант 1: Бесплатный PHP хостинг (рекомендуется)

### 1.1 InfinityFree (https://www.infinityfree.net/)

1. **Регистрация:**
   - Перейдите на https://www.infinityfree.net/
   - Зарегистрируйтесь (бесплатно)
   - Подтвердите email

2. **Создание сайта:**
   - В панели управления нажмите "Create Account"
   - Выберите домен (можно использовать бесплатный поддомен)
   - Запомните данные для FTP и MySQL

3. **Загрузка файлов:**
   - Используйте FTP клиент (FileZilla) или встроенный файловый менеджер
   - Загрузите все файлы в папку `htdocs` или `public_html`

4. **Настройка базы данных:**
   - В панели управления перейдите в "MySQL Databases"
   - Создайте новую базу данных
   - Импортируйте файл `database.sql` через phpMyAdmin
   - Обновите `config.php` с новыми данными подключения

5. **Обновление config.php:**
   ```php
   define('DB_HOST', 'sqlXXX.infinityfree.com'); // Ваш хост
   define('DB_USER', 'epiz_XXXXXX'); // Ваш пользователь
   define('DB_PASS', 'ваш_пароль');
   define('DB_NAME', 'epiz_XXXXXX_store'); // Ваше имя БД
   ```

### 1.2 000webhost (https://www.000webhost.com/)

1. **Регистрация и создание сайта:**
   - Зарегистрируйтесь на 000webhost.com
   - Создайте новый сайт
   - Получите доступ к файловому менеджеру и phpMyAdmin

2. **Загрузка файлов:**
   - Используйте файловый менеджер или FTP
   - Загрузите файлы в папку `public_html`

3. **База данных:**
   - Создайте БД в панели управления
   - Импортируйте `database.sql`
   - Обновите `config.php`

## Вариант 2: GitHub + Netlify/Vercel (только для статики)

**Примечание:** Netlify и Vercel не поддерживают PHP. Для PHP нужен специальный хостинг.

## Вариант 3: Хостинг университета

Если у вас есть доступ к университетскому хостингу:
1. Получите доступ к FTP и MySQL
2. Загрузите файлы
3. Создайте БД и импортируйте `database.sql`
4. Обновите `config.php`

## Создание Git репозитория

### На GitHub:

1. **Создайте репозиторий:**
   - Перейдите на https://github.com
   - Нажмите "New repository"
   - Назовите репозиторий (например, `store-website`)
   - Выберите "Public" или "Private"
   - НЕ добавляйте README, .gitignore или лицензию (они уже есть)

2. **Инициализируйте Git локально:**
   ```bash
   cd C:\xampp\htdocs\store_website
   git init
   git add .
   git commit -m "Initial commit: Store website project"
   ```

3. **Подключите к GitHub:**
   ```bash
   git remote add origin https://github.com/ВАШ_USERNAME/store-website.git
   git branch -M main
   git push -u origin main
   ```

4. **Ссылка на репозиторий будет:**
   ```
   https://github.com/ВАШ_USERNAME/store-website
   ```

## Важные замечания

1. **Безопасность:**
   - НЕ загружайте `config.php` с реальными паролями в публичный репозиторий
   - Создайте `config.example.php` с примером настроек
   - Добавьте `config.php` в `.gitignore`

2. **Изображения:**
   - Если изображения большие, рассмотрите использование внешних URL (Unsplash)
   - Или загрузите их отдельно на хостинг

3. **База данных:**
   - Убедитесь, что на хостинге есть поддержка MySQL
   - Проверьте лимиты на размер БД (обычно 50-100 МБ на бесплатных хостингах)

## Примеры ссылок для отчета

**Git репозиторий:**
```
https://github.com/ваш_username/store-website
```

**Сайт на хостинге:**
```
https://ваш-сайт.infinityfree.com/store_website/
или
https://ваш-сайт.000webhostapp.com/
```

**База данных:**
```
MySQL на том же хостинге (данные в config.php)
```
