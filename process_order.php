<?php
require_once 'config.php';

if (!isLoggedIn()) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    $comment = isset($_POST['comment']) ? trim($_POST['comment']) : '';
    
    // Валидация
    if (empty($full_name) || empty($phone) || empty($email) || empty($address)) {
        $_SESSION['order_error'] = "Заполните все обязательные поля";
        header("Location: checkout.php");
        exit();
    }
    
    // Получаем товары из корзины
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
    
    $stmt = $conn->prepare("
        SELECT p.id, p.name, p.price, COALESCE(sl.quantity, 1) as quantity
        FROM shopping_list sl
        JOIN products p ON sl.product_id = p.id
        WHERE sl.user_id = ?
    ");
    $stmt->bind_param("i", $user_id);
    $stmt->execute();
    $cart_items = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    $stmt->close();
    
    if (empty($cart_items)) {
        $_SESSION['order_error'] = "Корзина пуста";
        $conn->close();
        header("Location: shopping_list.php");
        exit();
    }
    
    // Вычисляем итоговую сумму
    $total_price = 0;
    foreach ($cart_items as $item) {
        $total_price += $item['price'] * $item['quantity'];
    }
    
    // Здесь можно создать таблицу orders и сохранить заказ
    // Для упрощения просто очищаем корзину и показываем сообщение об успехе
    
    // Очищаем корзину
    $delete_stmt = $conn->prepare("DELETE FROM shopping_list WHERE user_id = ?");
    $delete_stmt->bind_param("i", $user_id);
    $delete_stmt->execute();
    $delete_stmt->close();
    $conn->close();
    
    $_SESSION['order_success'] = "Заказ успешно оформлен! Сумма заказа: " . number_format($total_price, 0, ',', ' ') . " ₽. Мы свяжемся с вами в ближайшее время.";
    header("Location: shopping_list.php");
    exit();
} else {
    header("Location: checkout.php");
    exit();
}
?>
