# Быстрый старт: Размещение проекта на хостинге

## 📋 Что нужно сделать:

1. ✅ Создать Git репозиторий на GitHub
2. ✅ Загрузить код в репозиторий  
3. ✅ Разместить сайт на бесплатном хостинге
4. ✅ Настроить базу данных

---

## 🚀 Шаг 1: Git репозиторий (5 минут)

### Вариант A: Через GitHub Desktop (проще)

1. Скачайте: https://desktop.github.com/
2. Установите и войдите в GitHub
3. File → Add Local Repository
4. Выберите папку: `C:\xampp\htdocs\store_website`
5. Нажмите "Publish repository"
6. Введите название: `store-website`
7. Нажмите "Publish repository"

**Готово!** Ссылка будет: `https://github.com/ВАШ_USERNAME/store-website`

### Вариант B: Через командную строку

1. Откройте PowerShell в папке проекта
2. Выполните команды:

```powershell
cd C:\xampp\htdocs\store_website
git init
git add .
git commit -m "Initial commit: Store website"
```

3. На GitHub создайте новый репозиторий (New → New repository)
4. Выполните:

```powershell
git remote add origin https://github.com/ВАШ_USERNAME/store-website.git
git branch -M main
git push -u origin main
```

---

## 🌐 Шаг 2: Размещение на хостинге (15 минут)

### Рекомендуется: InfinityFree

**1. Регистрация:**
- https://www.infinityfree.net/
- Sign Up → заполните форму → подтвердите email

**2. Создание сайта:**
- Client Area → Create Account
- Выберите бесплатный домен (например: `mystore.infinityfreeapp.com`)
- Запомните данные для входа

**3. Загрузка файлов:**

**Способ A: Через файловый менеджер (проще)**
- В панели → File Manager
- Откройте папку `htdocs`
- Загрузите все файлы из `C:\xampp\htdocs\store_website`

**Способ B: Через FTP (FileZilla)**
- Скачайте FileZilla: https://filezilla-project.org/
- В панели → FTP Accounts → создайте аккаунт
- Подключитесь через FileZilla:
  - Host: `ftpupload.net` (или из панели)
  - Username: ваш FTP логин
  - Password: ваш FTP пароль
- Загрузите файлы в `htdocs`

**4. База данных:**
- В панели → MySQL Databases
- Create Database → запомните данные:
  - Host: `sqlXXX.infinityfree.com`
  - Username: `epiz_XXXXXX`
  - Password: `ваш_пароль`
  - Database: `epiz_XXXXXX_store`
- Нажмите "phpMyAdmin" → выберите вашу БД
- Импорт → выберите `database.sql` → Вперёд

**5. Обновление config.php:**
- Через File Manager откройте `config.php`
- Замените данные на те, что получили в MySQL Databases:

```php
define('DB_HOST', 'sqlXXX.infinityfree.com');
define('DB_USER', 'epiz_XXXXXX');
define('DB_PASS', 'ваш_пароль');
define('DB_NAME', 'epiz_XXXXXX_store');
```

**6. Проверка:**
- Откройте: `https://mystore.infinityfreeapp.com/store_website/`
- Должна открыться главная страница!

---

## 📝 Что указать в отчете:

### Git репозиторий:
```
https://github.com/ВАШ_USERNAME/store-website
```

### Сайт на хостинге:
```
https://mystore.infinityfreeapp.com/store_website/
```

### База данных:
```
MySQL на InfinityFree
Хост: sqlXXX.infinityfree.com
Имя БД: epiz_XXXXXX_store
```

---

## ⚠️ Важные замечания:

1. **config.php не в Git:**
   - Файл `config.php` добавлен в `.gitignore`
   - В репозитории будет только `config.example.php`
   - На хостинге создайте `config.php` с реальными данными

2. **Изображения:**
   - Изображения уже используют внешние URL (Unsplash)
   - Если нужны локальные, загрузите их в папку `images/` на хостинге

3. **Права доступа:**
   - Убедитесь, что файлы имеют права на чтение (обычно 644)
   - Папки должны иметь права 755

---

## 🆘 Если что-то не работает:

1. **Сайт не открывается:**
   - Проверьте, что файлы загружены в правильную папку (`htdocs` или `public_html`)
   - Проверьте путь: возможно нужно `https://yourname.infinityfreeapp.com/` без `/store_website`

2. **Ошибка подключения к БД:**
   - Проверьте данные в `config.php`
   - Убедитесь, что БД создана и данные импортированы

3. **Git не работает:**
   - Установите Git: https://git-scm.com/download/win
   - Или используйте GitHub Desktop

---

## 📞 Альтернативные хостинги:

- **000webhost:** https://www.000webhost.com/ (аналогично InfinityFree)
- **Хостинг университета:** используйте предоставленные данные

---

**Удачи с размещением проекта! 🎉**
