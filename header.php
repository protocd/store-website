<?php
require_once 'config.php';
header('Content-Type: text/html; charset=UTF-8');
$current_user = getCurrentUser();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title : 'Электронный магазин'; ?></title>
    <link rel="stylesheet" href="css/style.css">
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="index.php">
                        <span class="logo-icon">⚡</span>
                        <span class="logo-text">TechStore</span>
                    </a>
                </div>
                
                <nav class="navbar">
                    <ul class="nav-menu">
                        <li><a href="index.php" class="nav-link">Главная</a></li>
                        <li><a href="shop.php" class="nav-link">Магазин</a></li>
                        <li><a href="contact.php" class="nav-link">Контакты</a></li>
                        <?php if (isLoggedIn()): ?>
                            <li><a href="shopping_list.php" class="nav-link">🛒 Корзина</a></li>
                            <li><a href="feedback.php" class="nav-link">Обратная связь</a></li>
                        <?php endif; ?>
                    </ul>
                </nav>
                
                <div class="auth-section">
                    <?php if (isLoggedIn()): ?>
                        <div class="user-menu">
                            <span class="username"><?php echo htmlspecialchars($current_user['username']); ?></span>
                            <a href="?logout=1" class="btn-logout">Выйти</a>
                        </div>
                    <?php else: ?>
                        <div class="auth-buttons">
                            <button class="btn-auth" onclick="openModal('loginModal')">Вход</button>
                            <button class="btn-auth btn-primary" onclick="openModal('registerModal')">Регистрация</button>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </header>
    
    <!-- Модальные окна для авторизации -->
    <?php if (!isLoggedIn()): ?>
    <!-- Модальное окно входа -->
    <div id="loginModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('loginModal')">&times;</span>
            <h2>Вход в систему</h2>
            <?php if (isset($_SESSION['login_errors'])): ?>
                <div class="error-message">
                    <?php 
                    foreach ($_SESSION['login_errors'] as $error) {
                        echo "<p>" . htmlspecialchars($error) . "</p>";
                    }
                    unset($_SESSION['login_errors']);
                    ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="auth.php">
                <input type="hidden" name="action" value="login">
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                <div class="form-group">
                    <label for="login_username">Имя пользователя или Email:</label>
                    <input type="text" id="login_username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="login_password">Пароль:</label>
                    <input type="password" id="login_password" name="password" required>
                </div>
                <button type="submit" class="btn-submit">Войти</button>
            </form>
        </div>
    </div>
    
    <!-- Модальное окно регистрации -->
    <div id="registerModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal('registerModal')">&times;</span>
            <h2>Регистрация</h2>
            <?php if (isset($_SESSION['registration_errors'])): ?>
                <div class="error-message">
                    <?php 
                    foreach ($_SESSION['registration_errors'] as $error) {
                        echo "<p>" . htmlspecialchars($error) . "</p>";
                    }
                    unset($_SESSION['registration_errors']);
                    ?>
                </div>
            <?php endif; ?>
            <form method="POST" action="auth.php">
                <input type="hidden" name="action" value="register">
                <input type="hidden" name="redirect" value="<?php echo htmlspecialchars($_SERVER['REQUEST_URI']); ?>">
                <div class="form-group">
                    <label for="reg_username">Имя пользователя:</label>
                    <input type="text" id="reg_username" name="username" required minlength="3">
                </div>
                <div class="form-group">
                    <label for="reg_email">Email:</label>
                    <input type="email" id="reg_email" name="email" required>
                </div>
                <div class="form-group">
                    <label for="reg_password">Пароль:</label>
                    <input type="password" id="reg_password" name="password" required minlength="6">
                </div>
                <div class="form-group">
                    <label for="reg_confirm_password">Подтвердите пароль:</label>
                    <input type="password" id="reg_confirm_password" name="confirm_password" required minlength="6">
                </div>
                <button type="submit" class="btn-submit">Зарегистрироваться</button>
            </form>
        </div>
    </div>
    <?php endif; ?>
    
    <?php if (isset($_SESSION['success_message'])): ?>
        <div class="success-message">
            <?php 
            echo htmlspecialchars($_SESSION['success_message']);
            unset($_SESSION['success_message']);
            ?>
            <span class="close-message" onclick="this.parentElement.style.display='none'">&times;</span>
        </div>
    <?php endif; ?>
    
    <main class="main-content">
