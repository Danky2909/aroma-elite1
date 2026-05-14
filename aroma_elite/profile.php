<?php
$pageTitle = 'Личный кабинет';
require_once 'includes/header.php';
require_once 'config/database.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

$pdo = getDBConnection();
$user = $_SESSION['user'];

$orders = [];
if ($pdo) {
    $stmt = $pdo->prepare("
        SELECT o.*, COUNT(oi.id) as items_count, SUM(oi.quantity) as total_quantity
        FROM orders o
        LEFT JOIN order_items oi ON o.id = oi.order_id
        WHERE o.user_id = ?
        GROUP BY o.id
        ORDER BY o.created_at DESC
    ");
    $stmt->execute([$user['id']]);
    $orders = $stmt->fetchAll();
    
    foreach ($orders as &$order) {
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$order['id']]);
        $order['items'] = $stmt->fetchAll();
    }
}

$orderCount = count($orders);
$totalSpent = 0;
foreach ($orders as $order) {
    if ($order['status'] == 'completed') {
        $totalSpent += $order['total'];
    }
}
?>

<main>
    <div class="container profile-container">
        <!-- Приветственная карточка -->
        <div class="welcome-card">
            <div class="welcome-text">
                <h1>Привет, <?php echo htmlspecialchars($user['name']); ?>!</h1>
                <p>Рады видеть вас снова в Aroma Elite</p>
            </div>
            <div class="welcome-stats">
                <div class="stat">
                    <span class="stat-number"><?php echo $orderCount; ?></span>
                    <span class="stat-label">заказов</span>
                </div>
                <div class="stat">
                    <span class="stat-number"><?php echo number_format($totalSpent, 0, '', ' '); ?> ₽</span>
                    <span class="stat-label">потрачено</span>
                </div>
            </div>
        </div>
        
        <!-- Информация об аккаунте -->
        <div class="profile-section">
            <h3><i class="fas fa-user"></i> Мои данные</h3>
            <div class="info-grid">
                <div class="info-item">
                    <span class="info-label">Имя:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['name']); ?></span>
                </div>
                <div class="info-item">
                    <span class="info-label">Email:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['email']); ?></span>
                </div>
                <?php if (!empty($user['phone'])): ?>
                <div class="info-item">
                    <span class="info-label">Телефон:</span>
                    <span class="info-value"><?php echo htmlspecialchars($user['phone']); ?></span>
                </div>
                <?php endif; ?>
                <div class="info-item">
                    <span class="info-label">На сайте с:</span>
                    <span class="info-value"><?php echo date('d.m.Y', strtotime($user['registration_date'])); ?></span>
                </div>
            </div>
        </div>
        
        <!-- История заказов -->
        <div class="profile-section">
            <h3><i class="fas fa-shopping-bag"></i> История заказов</h3>
            
            <?php if (empty($orders)): ?>
                <div class="empty-orders">
                    <i class="fas fa-box-open"></i>
                    <p>У вас пока нет заказов</p>
                    <a href="catalog.php" class="btn" style="margin-top: 20px;">Выбрать аромат</a>
                </div>
            <?php else: ?>
                <div class="orders-list">
                    <?php foreach ($orders as $order): ?>
                        <div class="order-card">
                            <div class="order-header">
                                <div>
                                    <span class="order-number">Заказ #<?php echo $order['id']; ?></span>
                                    <span class="order-date">от <?php echo date('d.m.Y', strtotime($order['created_at'])); ?></span>
                                </div>
                                <span class="order-status <?php echo $order['status']; ?>">
                                    <?php 
                                    $statuses = [
                                        'pending' => 'Ожидает',
                                        'processing' => 'В обработке',
                                        'completed' => 'Выполнен',
                                        'cancelled' => 'Отменен'
                                    ];
                                    echo $statuses[$order['status']] ?? $order['status'];
                                    ?>
                                </span>
                            </div>
                            
                            <div class="order-items">
                                <?php foreach ($order['items'] as $item): ?>
                                <div class="order-item">
                                    <div class="order-item-info">
                                        <span class="order-item-name"><?php echo htmlspecialchars($item['product_name']); ?></span>
                                        <span class="order-item-quantity">× <?php echo $item['quantity']; ?></span>
                                    </div>
                                    <span class="order-item-price"><?php echo number_format($item['product_price'] * $item['quantity'], 0, '', ' '); ?> ₽</span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            
                            <div class="order-total">
                                <span>Итого:</span>
                                <span><?php echo number_format($order['total'], 0, '', ' '); ?> ₽</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- Настройки -->
        <div class="profile-section">
            <h3><i class="fas fa-cog"></i> Настройки</h3>
            <button class="logout-btn" id="logoutBtn">
                <i class="fas fa-sign-out-alt"></i> Выйти из аккаунта
            </button>
        </div>
    </div>
</main>

<style>
.welcome-card {
    background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
    border-radius: 20px;
    padding: 30px;
    margin-bottom: 30px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    flex-wrap: wrap;
    gap: 20px;
    border: 1px solid #333;
}

.welcome-text h1 {
    font-size: 28px;
    color: #ffffff;
    margin-bottom: 5px;
}

.welcome-text p {
    color: #888;
}

.welcome-stats {
    display: flex;
    gap: 30px;
}

.stat {
    text-align: center;
}

.stat-number {
    display: block;
    font-size: 28px;
    font-weight: 700;
    color: #ffffff;
}

.stat-label {
    font-size: 12px;
    color: #888;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(2, 1fr);
    gap: 15px;
}

.info-item {
    padding: 10px 0;
    border-bottom: 1px solid #222;
}

.info-label {
    color: #888;
    font-size: 13px;
    display: block;
    margin-bottom: 5px;
}

.info-value {
    color: #ffffff;
    font-size: 16px;
    font-weight: 500;
}

.empty-orders {
    text-align: center;
    padding: 50px;
}

.empty-orders i {
    font-size: 64px;
    color: #444;
    margin-bottom: 20px;
}

.empty-orders p {
    color: #888;
}

.order-item {
    display: flex;
    justify-content: space-between;
    padding: 10px 0;
    border-bottom: 1px solid #222;
}

.order-item-info {
    display: flex;
    gap: 10px;
}

.order-item-name {
    color: #ddd;
}

.order-item-quantity {
    color: #888;
    font-size: 13px;
}

.order-item-price {
    color: #ffffff;
    font-weight: 500;
}

@media (max-width: 768px) {
    .welcome-card {
        flex-direction: column;
        text-align: center;
    }
    
    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>