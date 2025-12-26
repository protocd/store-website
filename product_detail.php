<?php
require_once 'config.php';

if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: shop.php");
    exit();
}

$product_id = intval($_GET['id']);
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $product_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    $stmt->close();
    $conn->close();
    header("Location: shop.php");
    exit();
}

$product = $result->fetch_assoc();
$stmt->close();

// Парсим характеристики
$characteristics = [];
if (!empty($product['characteristics'])) {
    // Заменяем экранированные \n (включая двойные \\n) на реальные переносы строк
    $characteristics_text = $product['characteristics'];
    $characteristics_text = str_replace('\\\\n', "\n", $characteristics_text); // Двойные обратные слэши
    $characteristics_text = str_replace('\\n', "\n", $characteristics_text); // Одинарные обратные слэши
    $lines = explode("\n", $characteristics_text);
    foreach ($lines as $line) {
        $line = trim($line);
        if (!empty($line) && strpos($line, ':') !== false) {
            list($key, $value) = explode(':', $line, 2);
            $characteristics[trim($key)] = trim($value);
        }
    }
}

$page_title = $product['name'] . " - TechStore";
$conn->close();
require_once 'header.php';
?>

<section class="product-detail-section">
    <div class="container">
        <div class="breadcrumb">
            <a href="index.php">Главная</a> / 
            <a href="shop.php">Магазин</a> / 
            <span><?php echo htmlspecialchars($product['name']); ?></span>
        </div>
        
        <div class="product-detail">
            <div class="product-detail-image">
                <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                     alt="<?php echo htmlspecialchars($product['name']); ?>"
                     onerror="this.src='images/placeholder.jpg'">
            </div>
            
            <div class="product-detail-info">
                <h1><?php echo htmlspecialchars($product['name']); ?></h1>
                <div class="product-category">Категория: <?php echo htmlspecialchars($product['category']); ?></div>
                
                <div class="product-price-large">
                    <?php echo number_format($product['price'], 0, ',', ' '); ?> ₽
                </div>
                
                <div class="product-stock">
                    <?php if ($product['stock_quantity'] > 0): ?>
                        <span class="in-stock-large">✓ В наличии (<?php echo $product['stock_quantity']; ?> шт.)</span>
                    <?php else: ?>
                        <span class="out-of-stock-large">✗ Нет в наличии</span>
                    <?php endif; ?>
                </div>
                
                <?php if (!empty($product['short_description'])): ?>
                    <div class="product-short-desc">
                        <p><?php echo htmlspecialchars($product['short_description']); ?></p>
                    </div>
                <?php endif; ?>
                
                <div class="product-actions">
                    <?php if (isLoggedIn() && $product['stock_quantity'] > 0): ?>
                        <button onclick="addToCart(<?php echo $product['id']; ?>)" class="btn-add-to-cart-large">
                            🛒 Добавить в корзину
                        </button>
                    <?php elseif (!isLoggedIn()): ?>
                        <p class="login-required">Войдите, чтобы добавить товар в корзину</p>
                    <?php endif; ?>
                    <a href="shop.php" class="btn-back">← Вернуться в магазин</a>
                </div>
            </div>
        </div>
        
        <div class="product-description-section">
            <h2>Описание</h2>
            <div class="product-full-description">
                <p><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>
            </div>
        </div>
        
        <?php if (!empty($characteristics)): ?>
            <div class="product-characteristics">
                <h2>Характеристики</h2>
                <table class="characteristics-table">
                    <?php foreach ($characteristics as $key => $value): ?>
                        <tr>
                            <td class="char-name"><strong><?php echo htmlspecialchars($key); ?>:</strong></td>
                            <td class="char-value"><?php echo nl2br(htmlspecialchars($value)); ?></td>
                        </tr>
                    <?php endforeach; ?>
                </table>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'footer.php'; ?>
