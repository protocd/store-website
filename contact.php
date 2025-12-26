<?php
require_once 'config.php';
$page_title = "Контакты - TechStore";
require_once 'header.php';
?>

<section class="contact-section">
    <div class="container">
        <h1>Контакты</h1>
        
        <div class="contact-content">
            <div class="contact-info">
                <h2>Свяжитесь с нами</h2>
                
                <div class="contact-item">
                    <div class="contact-icon">📍</div>
                    <div class="contact-details">
                        <h3>Адрес</h3>
                        <p>г. Москва, ул. Электронная, д. 42</p>
                        <p>Индекс: 123456</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">📞</div>
                    <div class="contact-details">
                        <h3>Телефон</h3>
                        <p>+7 (495) 123-45-67</p>
                        <p>+7 (800) 123-45-67 (бесплатно по России)</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">✉️</div>
                    <div class="contact-details">
                        <h3>Email</h3>
                        <p>info@techstore.ru</p>
                        <p>support@techstore.ru</p>
                    </div>
                </div>
                
                <div class="contact-item">
                    <div class="contact-icon">🕒</div>
                    <div class="contact-details">
                        <h3>Режим работы</h3>
                        <p>Понедельник - Пятница: 9:00 - 21:00</p>
                        <p>Суббота - Воскресенье: 10:00 - 20:00</p>
                    </div>
                </div>
            </div>
            
            <div class="map-container">
                <h2>Как нас найти</h2>
                <div class="map-placeholder">
                    <p>Карта расположения магазина</p>
                    <p class="map-note">(Здесь может быть встроена интерактивная карта)</p>
                </div>
            </div>
        </div>
        
        <?php if (isLoggedIn()): ?>
            <div class="feedback-link-box">
                <h2>Есть вопросы?</h2>
                <p>Если у вас есть вопросы или предложения, вы можете отправить нам сообщение через форму обратной связи.</p>
                <a href="feedback.php" class="btn-primary">Перейти к форме обратной связи</a>
            </div>
        <?php else: ?>
            <div class="login-required-box">
                <h2>Хотите связаться с нами?</h2>
                <p>Войдите в систему, чтобы получить доступ к форме обратной связи и другим дополнительным возможностям.</p>
                <button onclick="openModal('loginModal')" class="btn-primary">Войти</button>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'footer.php'; ?>
