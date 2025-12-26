<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// Обработка добавления товара в список
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_product'])) {
    $conn = getDBConnection();
    
    // Проверяем наличие поля quantity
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
        
        // Пересоздаем внешние ключи (без UNIQUE индекса)
        $conn->query("ALTER TABLE shopping_list ADD CONSTRAINT shopping_list_ibfk_1 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
        $conn->query("ALTER TABLE shopping_list ADD CONSTRAINT shopping_list_ibfk_2 FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE");
    }
    $check_column->close();
    
    $product_id = intval($_POST['product_id']);
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 1;
    
    // Проверяем, есть ли уже такой товар в корзине
    $check_stmt = $conn->prepare("SELECT id, COALESCE(quantity, 1) as quantity FROM shopping_list WHERE user_id = ? AND product_id = ?");
    $check_stmt->bind_param("ii", $user_id, $product_id);
    $check_stmt->execute();
    $existing = $check_stmt->get_result()->fetch_assoc();
    $check_stmt->close();
    
    if ($existing) {
        // Увеличиваем количество
        $current_qty = isset($existing['quantity']) ? $existing['quantity'] : 1;
        $new_quantity = $current_qty + $quantity;
        $update_stmt = $conn->prepare("UPDATE shopping_list SET quantity = ? WHERE id = ?");
        $update_stmt->bind_param("ii", $new_quantity, $existing['id']);
        $update_stmt->execute();
        $update_stmt->close();
    } else {
        // Добавляем новый товар
        $stmt = $conn->prepare("INSERT INTO shopping_list (user_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->bind_param("iii", $user_id, $product_id, $quantity);
        $stmt->execute();
        $stmt->close();
    }
    
    $conn->close();
    header("Location: shopping_list.php");
    exit();
}

// Обработка удаления товара из списка
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_product'])) {
    $conn = getDBConnection();
    $product_id = intval($_POST['product_id']);
    $stmt = $conn->prepare("DELETE FROM shopping_list WHERE user_id = ? AND product_id = ?");
    $stmt->bind_param("ii", $user_id, $product_id);
    $stmt->execute();
    $stmt->close();
    $conn->close();
    header("Location: shopping_list.php");
    exit();
}

// Обработка изменения количества
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    $conn = getDBConnection();
    
    // Проверяем наличие поля quantity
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
        
        // Пересоздаем внешние ключи (без UNIQUE индекса)
        $conn->query("ALTER TABLE shopping_list ADD CONSTRAINT shopping_list_ibfk_1 FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE");
        $conn->query("ALTER TABLE shopping_list ADD CONSTRAINT shopping_list_ibfk_2 FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE");
    }
    $check_column->close();
    
    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    
    if ($quantity <= 0) {
        // Удаляем товар, если количество 0 или меньше
        $stmt = $conn->prepare("DELETE FROM shopping_list WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("ii", $user_id, $product_id);
        $stmt->execute();
        $stmt->close();
    } else {
        // Обновляем количество
        $stmt = $conn->prepare("UPDATE shopping_list SET quantity = ? WHERE user_id = ? AND product_id = ?");
        $stmt->bind_param("iii", $quantity, $user_id, $product_id);
        $stmt->execute();
        $stmt->close();
    }
    
    $conn->close();
    header("Location: shopping_list.php");
    exit();
}

// Проверяем наличие поля quantity и добавляем его, если нужно
$conn = getDBConnection();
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

// Получаем список покупок пользователя
$stmt = $conn->prepare("
    SELECT p.id, p.name, p.price, p.short_description, p.image_path, p.stock_quantity, 
           sl.added_at, COALESCE(sl.quantity, 1) as quantity
    FROM shopping_list sl
    JOIN products p ON sl.product_id = p.id
    WHERE sl.user_id = ?
    ORDER BY sl.added_at DESC
");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$shopping_list = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();

$page_title = "Корзина - TechStore";
require_once 'header.php';
?>

<section class="shopping-list-section">
    <div class="container">
        <h1>🛒 Моя корзина</h1>
        
        <?php if (isset($_SESSION['order_success'])): ?>
            <div class="success-message">
                <?php 
                echo htmlspecialchars($_SESSION['order_success']);
                unset($_SESSION['order_success']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (isset($_SESSION['order_error'])): ?>
            <div class="error-message">
                <?php 
                echo htmlspecialchars($_SESSION['order_error']);
                unset($_SESSION['order_error']);
                ?>
            </div>
        <?php endif; ?>
        
        <?php if (empty($shopping_list)): ?>
            <div class="empty-list">
                <p>Ваша корзина пуста.</p>
                <a href="shop.php" class="btn-primary">Перейти в магазин</a>
            </div>
        <?php else: ?>
            <div class="shopping-list-summary">
                <?php
                $total_items = 0;
                $total_price = 0;
                foreach ($shopping_list as $item) {
                    $quantity = isset($item['quantity']) ? $item['quantity'] : 1;
                    $total_items += $quantity;
                    $total_price += $item['price'] * $quantity;
                }
                ?>
                <p>Всего товаров в корзине: <strong><?php echo $total_items; ?></strong> (<?php echo count($shopping_list); ?> позиций)</p>
                <p>Общая стоимость: <strong><?php echo number_format($total_price, 0, ',', ' '); ?> ₽</strong></p>
            </div>
            
            <div class="checkout-section">
                <a href="checkout.php" class="btn-checkout">💳 Оформить заказ</a>
            </div>
            
            <div class="shopping-list-grid">
                <?php foreach ($shopping_list as $item): ?>
                    <div class="shopping-list-item">
                        <div class="item-image">
                            <img src="<?php echo htmlspecialchars($item['image_path']); ?>" 
                                 alt="<?php echo htmlspecialchars($item['name']); ?>"
                                 onerror="this.src='images/placeholder.jpg'">
                        </div>
                        <div class="item-info">
                            <h3><a href="product_detail.php?id=<?php echo $item['id']; ?>"><?php echo htmlspecialchars($item['name']); ?></a></h3>
                            <p class="item-description"><?php echo htmlspecialchars($item['short_description']); ?></p>
                            <div class="item-details">
                                <span class="item-price"><?php echo number_format($item['price'], 0, ',', ' '); ?> ₽ за шт.</span>
                                <?php if ($item['stock_quantity'] > 0): ?>
                                    <span class="in-stock">В наличии (<?php echo $item['stock_quantity']; ?> шт.)</span>
                                <?php else: ?>
                                    <span class="out-of-stock">Нет в наличии</span>
                                <?php endif; ?>
                            </div>
                            <div class="item-quantity-section">
                                <form method="POST" class="quantity-form" style="display: inline-flex; align-items: center; gap: 0.5rem;">
                                    <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                    <label>Количество:</label>
                                    <input type="number" name="quantity" value="<?php echo isset($item['quantity']) ? $item['quantity'] : 1; ?>" 
                                           min="1" max="<?php echo $item['stock_quantity']; ?>" 
                                           class="quantity-input" style="width: 60px; padding: 0.25rem;">
                                    <button type="submit" name="update_quantity" class="btn-update-quantity">Обновить</button>
                                </form>
                                <div class="item-total-price">
                                    Итого: <strong><?php echo number_format($item['price'] * (isset($item['quantity']) ? $item['quantity'] : 1), 0, ',', ' '); ?> ₽</strong>
                                </div>
                            </div>
                            <div class="item-added">Добавлено: <?php echo date('d.m.Y H:i', strtotime($item['added_at'])); ?></div>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <button type="submit" name="remove_product" class="btn-remove" onclick="return confirm('Удалить товар из корзины?')">
                                    Удалить из корзины
                                </button>
                            </form>
                            <a href="product_detail.php?id=<?php echo $item['id']; ?>" class="btn-view">Подробнее</a>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </div>
</section>

<?php require_once 'footer.php'; ?>
