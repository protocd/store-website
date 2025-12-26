<?php
require_once 'config.php';
$page_title = "Магазин - TechStore";
require_once 'header.php';

// Получаем все продукты
$conn = getDBConnection();
$stmt = $conn->prepare("SELECT id, name, category, price, short_description, image_path, stock_quantity FROM products ORDER BY name");
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$conn->close();
?>

<section class="shop-section">
    <div class="container">
        <h1>Каталог товаров</h1>
        
        <div class="shop-controls">
            <div class="products-count">
                Найдено товаров: <?php echo count($products); ?>
            </div>
        </div>
        
        <div class="products-table-container">
            <table class="products-table">
                <thead>
                    <tr>
                        <th>Изображение</th>
                        <th>Название</th>
                        <th>Категория</th>
                        <th>Краткое описание</th>
                        <th>Цена</th>
                        <th>Наличие</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($products)): ?>
                        <tr>
                            <td colspan="7" class="text-center">Товары не найдены</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($products as $product): ?>
                            <tr>
                                <td>
                                    <img src="<?php echo htmlspecialchars($product['image_path']); ?>" 
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         class="product-thumbnail"
                                         width="80"
                                         height="80"
                                         loading="lazy"
                                         onerror="this.onerror=null; this.src='https://via.placeholder.com/80x80/2563eb/ffffff?text='+encodeURIComponent('<?php echo substr(htmlspecialchars($product['name']), 0, 1); ?>');">
                                </td>
                                <td><strong><?php echo htmlspecialchars($product['name']); ?></strong></td>
                                <td><?php echo htmlspecialchars($product['category']); ?></td>
                                <td><?php echo htmlspecialchars($product['short_description']); ?></td>
                                <td class="price-cell"><?php echo number_format($product['price'], 0, ',', ' '); ?> ₽</td>
                                <td>
                                    <?php if ($product['stock_quantity'] > 0): ?>
                                        <span class="in-stock">В наличии (<?php echo $product['stock_quantity']; ?>)</span>
                                    <?php else: ?>
                                        <span class="out-of-stock">Нет в наличии</span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <a href="product_detail.php?id=<?php echo $product['id']; ?>" 
                                       class="btn-view-detail" 
                                       title="Посмотреть подробнее">
                                        Подробнее
                                    </a>
                                    <?php if (isLoggedIn() && $product['stock_quantity'] > 0): ?>
                                        <button onclick="addToCart(<?php echo $product['id']; ?>)" 
                                                class="btn-add-to-cart" 
                                                title="Добавить в корзину">
                                            🛒 В корзину
                                        </button>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</section>

<?php require_once 'footer.php'; ?>
