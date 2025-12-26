<?php
require_once 'config.php';

// Обработка регистрации
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    
    $errors = [];
    
    if (empty($username) || strlen($username) < 3) {
        $errors[] = "Имя пользователя должно содержать минимум 3 символа";
    }
    
    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Некорректный email адрес";
    }
    
    if (empty($password) || strlen($password) < 6) {
        $errors[] = "Пароль должен содержать минимум 6 символов";
    }
    
    if ($password !== $confirm_password) {
        $errors[] = "Пароли не совпадают";
    }
    
    if (empty($errors)) {
        $conn = getDBConnection();
        
        // Проверка существования пользователя
        $stmt = $conn->prepare("SELECT id FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $errors[] = "Пользователь с таким именем или email уже существует";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (username, email, password) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hashed_password);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = "Регистрация успешна! Теперь вы можете войти.";
                $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $errors[] = "Ошибка при регистрации. Попробуйте еще раз.";
            }
        }
        
        $stmt->close();
        $conn->close();
    }
    
    if (!empty($errors)) {
        $_SESSION['registration_errors'] = $errors;
        $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
        header("Location: " . $redirect);
        exit();
    }
}

// Обработка входа
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'login') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    
    $errors = [];
    
    if (empty($username) || empty($password)) {
        $errors[] = "Заполните все поля";
    }
    
    if (empty($errors)) {
        $conn = getDBConnection();
        $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            if (password_verify($password, $user['password'])) {
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['success_message'] = "Добро пожаловать, " . $user['username'] . "!";
                $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
                header("Location: " . $redirect);
                exit();
            } else {
                $errors[] = "Неверный пароль";
            }
        } else {
            $errors[] = "Пользователь не найден";
        }
        
        $stmt->close();
        $conn->close();
    }
    
    if (!empty($errors)) {
        $_SESSION['login_errors'] = $errors;
        $redirect = isset($_POST['redirect']) ? $_POST['redirect'] : 'index.php';
        header("Location: " . $redirect);
        exit();
    }
}

// Обработка выхода
if (isset($_GET['logout'])) {
    session_destroy();
    $redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'index.php';
    header("Location: " . $redirect);
    exit();
}
?>
