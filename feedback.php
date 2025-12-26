<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';
$subject = '';
$message = '';

// Обработка отправки формы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit_feedback'])) {
    $subject = trim($_POST['subject']);
    $message = trim($_POST['message']);
    
    if (empty($subject) || empty($message)) {
        $error_message = "Заполните все поля";
    } else {
        $conn = getDBConnection();
        $stmt = $conn->prepare("INSERT INTO feedback (user_id, subject, message) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $user_id, $subject, $message);
        
        if ($stmt->execute()) {
            $success_message = "Спасибо за ваше обращение! Мы свяжемся с вами в ближайшее время.";
            $subject = '';
            $message = '';
        } else {
            $error_message = "Ошибка при отправке сообщения. Попробуйте еще раз.";
        }
        
        $stmt->close();
        $conn->close();
    }
}

$page_title = "Обратная связь - TechStore";
require_once 'header.php';
?>

<section class="feedback-section">
    <div class="container">
        <h1>Обратная связь</h1>
        
        <?php if (!empty($success_message)): ?>
            <div class="success-message">
                <?php echo htmlspecialchars($success_message); ?>
            </div>
        <?php endif; ?>
        
        <?php if (!empty($error_message)): ?>
            <div class="error-message">
                <?php echo htmlspecialchars($error_message); ?>
            </div>
        <?php endif; ?>
        
        <div class="feedback-form-container">
            <form method="POST" class="feedback-form">
                <div class="form-group">
                    <label for="subject">Тема обращения:</label>
                    <input type="text" id="subject" name="subject" required 
                           value="<?php echo htmlspecialchars($subject); ?>"
                           placeholder="Введите тему обращения">
                </div>
                
                <div class="form-group">
                    <label for="message">Сообщение:</label>
                    <textarea id="message" name="message" rows="8" required 
                              placeholder="Опишите ваш вопрос или проблему"><?php echo htmlspecialchars($message); ?></textarea>
                </div>
                
                <button type="submit" name="submit_feedback" class="btn-submit">Отправить</button>
            </form>
        </div>
        
        <div class="contact-info-box">
            <h2>Альтернативные способы связи</h2>
            <p><strong>Email:</strong> info@techstore.ru</p>
            <p><strong>Телефон:</strong> +7 (495) 123-45-67</p>
            <p><strong>Адрес:</strong> г. Москва, ул. Электронная, д. 42</p>
            <p><strong>Режим работы:</strong> Пн-Пт: 9:00 - 21:00, Сб-Вс: 10:00 - 20:00</p>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
