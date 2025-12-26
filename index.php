<?php
require_once 'config.php';
$page_title = "Главная - TechStore";
require_once 'header.php';

// Получаем несколько продуктов для обзора
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id, name, price, short_description, image_path FROM products LIMIT 6");
$stmt->execute();
$featured_products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<section class="hero-section">
    <div class="slideshow-container">
        <div class="slide active">
            <div class="slide-content">
                <h1>Добро пожаловать в TechStore</h1>
                <p>Современная электроника для вашей жизни</p>
                <a href="shop.php" class="btn-primary">Перейти в магазин</a>
            </div>
        </div>
        <div class="slide">
            <div class="slide-content">
                <h1>Новейшие технологии</h1>
                <p>Только оригинальная продукция с гарантией</p>
                <a href="shop.php" class="btn-primary">Смотреть каталог</a>
            </div>
        </div>
        <div class="slide">
            <div class="slide-content">
                <h1>Лучшие цены</h1>
                <p>Конкурентные цены и специальные предложения</p>
                <a href="shop.php" class="btn-primary">Узнать больше</a>
            </div>
        </div>
        
        <a class="prev" onclick="changeSlide(-1)">&#10094;</a>
        <a class="next" onclick="changeSlide(1)">&#10095;</a>
        
        <div class="slideshow-dots">
            <span class="dot active" onclick="currentSlide(1)"></span>
            <span class="dot" onclick="currentSlide(2)"></span>
            <span class="dot" onclick="currentSlide(3)"></span>
        </div>
    </div>
</section>

<section class="about-section">
    <div class="container">
        <h2>О нашем магазине</h2>
        <div class="about-content">
            <div class="about-text">
                <p>TechStore - это ведущий интернет-магазин электроники, который предлагает широкий ассортимент качественных товаров для различных потребностей. Мы работаем с 2015 года и за это время завоевали доверие тысяч клиентов.</p>
                <p>Наш магазин специализируется на продаже:</p>
                <ul>
                    <li>Ноутбуков и компьютеров</li>
                    <li>Смартфонов и планшетов</li>
                    <li>Периферийных устройств</li>
                    <li>Комплектующих для ПК</li>
                    <li>Аудиотехники</li>
                    <li>Мониторов и дисплеев</li>
                </ul>
                <p>Мы предлагаем только оригинальную продукцию от проверенных производителей с официальной гарантией. Наша команда специалистов всегда готова помочь вам с выбором подходящего устройства.</p>
            </div>
        </div>
    </div>
</section>

<section class="featured-products">
    <div class="container">
        <h2>Популярные товары</h2>
        <div class="products-grid">
            <?php foreach ($featured_products as $product): ?>
                <div class="product-card">
                    <div class="product-image">
                        <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                             alt="<?php echo htmlspecialchars($product['name']); ?>"
                             onerror="this.src='images/placeholder.jpg'">
                    </div>
                    <div class="product-info">
                        <h3><?php echo htmlspecialchars($product['name']); ?></h3>
                        <p class="product-description"><?php echo htmlspecialchars($product['short_description']); ?></p>
                        <p class="product-price"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</p>
                        <a href="product_detail.php?id=<?php echo $product['id']; ?>" class="btn-view">Подробнее</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
        <div class="text-center" style="margin-top: 30px;">
            <a href="shop.php" class="btn-primary">Посмотреть все товары</a>
        </div>
    </div>
</section>

<section class="advantages-section">
    <div class="container">
        <h2>Почему выбирают нас</h2>
        <div class="advantages-grid">
            <div class="advantage-card">
                <div class="advantage-icon">🚚</div>
                <h3>Быстрая доставка</h3>
                <p>Доставка по всей России в течение 1-3 дней</p>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon">✓</div>
                <h3>Гарантия качества</h3>
                <p>Официальная гарантия на всю продукцию</p>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon">💰</div>
                <h3>Лучшие цены</h3>
                <p>Конкурентные цены и регулярные акции</p>
            </div>
            <div class="advantage-card">
                <div class="advantage-icon">🎧</div>
                <h3>Техподдержка</h3>
                <p>Квалифицированная помощь в выборе и настройке</p>
            </div>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
