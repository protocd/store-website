<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Получаем товары из корзины
$conn = getDBConnection();

// Проверяем наличие поля quantity и добавляем его, если нужно
$check_column = $conn->query("SHOW COLUMNS FROM shopping_list LIKE 'quantity'");
if ($check_column->num_rows == 0) {
    // Удаляем внешние ключи, если есть
    $fk_check = $conn->query("SELECT CONSTRAINT_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'shopping_list' AND CONSTRAINT_NAME LIKE 'shopping_list_ibfk%'");
    while ($fk = $fk_check->fetch_assoc()) {
        $conn->query("ALTER TABLE shopping_list DROP FOREIGN KEY " . $fk['CONSTRAINT_NAME']);
    }
    $fk_check->close();
    
    // Удаляем индекс
    $index_check = $conn->query("SHOW INDEX FROM shopping_list WHERE Key_name = 'unique_user_product'");
    if ($index_check->num_rows > 0) {
        $conn->query("ALTER TABLE shopping_list DROP INDEX unique_user_product");
    }
    $index_check->close();
    
    // Добавляем поле quantity
    $conn->query("ALTER TABLE shopping_list ADD COLUMN quantity INT DEFAULT 1 AFTER product_id");
    
    // Обновляем существующие записи
    $conn->query("UPDATE shopping_list SET quantity = 1 WHERE quantity IS NULL");
    
    // Пересоздаем внешние ключи (без UNIQUE индекса)
    $conn->query("ALTER TABLE shopping_list ADD CONSTRAINT shopping_list_ibfk_1 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
    $conn->query("ALTER TABLE shopping_list ADD CONSTRAINT shopping_list_ibfk_2 FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE");
}
$check_column->close();

$stmt = $conn->prepare("
    SELECT p.id, p.name, p.price, p.short_description, p.image_path, p.stock_quantity, 
           COALESCE(sl.quantity, 1) as quantity
    FROM shopping_list sl
    JOIN products p ON sl.product_id = p.id
    WHERE sl.user_id = ?
    ORDER BY sl.added_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Вычисляем итоговую сумму
$total_items = 0;
$total_price = 0;
foreach ($cart_items as $item) {
    $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
    $total_items += $quantity;
    $total_price += $item['price'] * $quantity;
}

$page_title = "Оформление заказа - TechStore";
require_once 'header.php';
?>

<section class="checkout-page-section">
    <div class="container">
        <h1>💳 Оформление заказа</h1>
        
        <?php if (empty($cart_items)): ?>
            <div class="empty-cart">
                <p>Ваша корзина пуста.</p>
                <a href="shop.php" class="btn-primary">Перейти в магазин</a>
            </div>
        <?php else: ?>
            <div class="checkout-content">
                <div class="order-summary">
                    <h2>Состав заказа</h2>
                    <div class="order-items">
                        <?php foreach ($cart_items as $item): ?>
                            <div class="order-item">
                                <div class="order-item-info">
                                    <h3><?php echo htmlspecialchars($item['name']); ?></h3>
                                    <p><?php echo htmlspecialchars($item['short_description']); ?></p>
                                </div>
                                <div class="order-item-quantity">
                                    <span>Количество: <?php echo isset($item['quantity']) ? $item['quantity'] : 1; ?></span>
                                </div>
                                <div class="order-item-price">
                                    <span><?php echo number_format($item['price'] * (isset($item['quantity']) ? $item['quantity'] : 1), 0, ',', ' '); ?> ₽</span>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="order-total">
                        <div class="total-line">
                            <span>Товаров:</span>
                            <span><strong><?php echo $total_items; ?> шт.</strong></span>
                        </div>
                        <div class="total-line">
                            <span>Итого к оплате:</span>
                            <span class="total-price"><strong><?php echo number_format($total_price, 0, ',', ' '); ?> ₽</strong></span>
                        </div>
                    </div>
                </div>
                
                <div class="checkout-form-section">
                    <h2>Данные для доставки</h2>
                    <form method="POST" action="process_order.php" class="checkout-form">
                        <div class="form-group">
                            <label for="full_name">ФИО:</label>
                            <input type="text" id="full_name" name="full_name" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="phone">Телефон:</label>
                            <input type="tel" id="phone" name="phone" required placeholder="+7 (___) ___-__-__">
                        </div>
                        
                        <div class="form-group">
                            <label for="email">Email:</label>
                            <input type="email" id="email" name="email" required value="<?php echo htmlspecialchars($current_user['email']); ?>">
                        </div>
                        
                        <div class="form-group">
                            <label for="address">Адрес доставки:</label>
                            <textarea id="address" name="address" rows="3" required placeholder="Город, улица, дом, квартира"></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="comment">Комментарий к заказу (необязательно):</label>
                            <textarea id="comment" name="comment" rows="3"></textarea>
                        </div>
                        
                        <div class="checkout-actions">
                            <a href="shopping_list.php" class="btn-back">← Вернуться в корзину</a>
                            <button type="submit" class="btn-submit-order">Подтвердить заказ</button>
                        </div>
                    </form>
                </div>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'footer.php'; ?>
