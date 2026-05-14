<?php
// ВКЛЮЧАЕМ РЕЖИМ ОШИБОК (Потом можно убрать, когда всё заработает)
ini_set('display_errors', 1);
error_reporting(E_ALL);

 $pageTitle = 'Оформление заказа';
require_once 'includes/header.php';
require_once 'config/database.php';

if (!isset($_SESSION['user'])) {
    header('Location: index.php');
    exit;
}

 $user = $_SESSION['user'];
 $pdo = getDBConnection();

if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$user['id']]);
    $userData = $stmt->fetch();
}

 $order_success = false;
 $order_error = '';

// Обработка формы
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    $cart_items_json = $_POST['cart_items'] ?? '[]';
    $cart_items = json_decode($cart_items_json, true);
    
    $address = trim($_POST['address'] ?? '');
    $delivery_date = trim($_POST['delivery_date'] ?? '');
    $comment = trim($_POST['comment'] ?? '');
    $payment_method = trim($_POST['payment_method'] ?? '');
    
    if (empty($cart_items) || $cart_items_json === '[]') {
        $order_error = 'Данные корзины не дошли до сервера. Попробуйте обновить страницу.';
    } elseif (empty($address)) {
        $order_error = 'Укажите адрес доставки';
    } elseif (empty($delivery_date)) {
        $order_error = 'Выберите дату доставки';
    } elseif (empty($payment_method)) {
        $order_error = 'Выберите способ оплаты';
    } else {
        try {
            $pdo->beginTransaction();
            $calculated_total = 0;
            $verified_items = [];
            
            foreach ($cart_items as $item) {
                $pid = intval($item['id'] ?? 0);
                $qty = intval($item['quantity'] ?? 0);
                
                if ($pid <= 0 || $qty <= 0) continue;
                
                $stmt = $pdo->prepare("SELECT id, name, price, image FROM products WHERE id = ? AND is_active = 1");
                $stmt->execute([$pid]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
                
                if ($product) {
                    $calculated_total += floatval($product['price']) * $qty;
                    $verified_items[] = [
                        'id' => $product['id'],
                        'name' => $product['name'],
                        'price' => $product['price'],
                        'image' => $product['image'],
                        'quantity' => $qty
                    ];
                } else {
                    throw new Exception("Товар с ID {$pid} не найден.");
                }
            }
            
            if (empty($verified_items)) {
                throw new Exception("Корзина пуста или товары недоступны.");
            }
            
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, total, address, delivery_date, comment, payment_method, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
            $stmt->execute([$user['id'], $calculated_total, $address, $delivery_date, $comment, $payment_method]);
            $order_id = $pdo->lastInsertId();
            
            $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, product_image, quantity) VALUES (?, ?, ?, ?, ?, ?)");
            foreach ($verified_items as $item) {
                $stmt->execute([$order_id, $item['id'], $item['name'], $item['price'], $item['image'], $item['quantity']]);
            }
            
            $pdo->commit();
            $order_success = true;
            
        } catch (Exception $e) {
            $pdo->rollBack();
            $order_error = 'Ошибка базы данных: ' . $e->getMessage();
        }
    }
}
?>

<main>
    <div class="container">
        <h2 class="section-title">Оформление заказа</h2>
        
        <!-- ВРЕМЕННЫЙ БЛОК ОШИБКИ (Приклеен к верху, нельзя не заметить) -->
        <?php if ($order_error): ?>
            <div style="position: fixed; top: 0; left: 0; width: 100%; background: #ff4444; color: white; padding: 20px; z-index: 99999; text-align: center; font-weight: bold; box-shadow: 0 4px 10px rgba(0,0,0,0.5);">
                <?php echo htmlspecialchars($order_error); ?>
                <br><small>Скопируй этот текст и отправь мне, если не понимаешь причину.</small>
            </div>
            <div style="height: 80px;"></div>
        <?php endif; ?>

        <?php if ($order_success): ?>
            <div class="checkout-success">
                <i class="fas fa-check-circle" style="font-size: 64px; color: #4caf50; margin-bottom: 20px;"></i>
                <h3>Заказ оформлен!</h3>
                <p>Номер заказа: <strong>#<?php echo $order_id; ?></strong></p>
                <p>Мы свяжемся с вами для подтверждения.</p>
                <a href="profile.php" class="btn">В личный кабинет</a>
            </div>
            <!-- ЧИСТИМ КОРЗИНУ ТОЛЬКО ПОСЛЕ УСПЕХА -->
            <script>localStorage.removeItem('aroma_elite_cart');</script>
        <?php else: ?>
            
            <div class="contacts-container">
                <div class="contact-form">
                    <form method="POST" id="checkoutForm">
                        <h3>Данные для доставки</h3>
                        
                        <div class="form-group">
                            <input type="text" name="name" value="<?php echo htmlspecialchars($userData['name'] ?? ''); ?>" placeholder="Ваше имя" required>
                        </div>
                        <div class="form-group">
                            <input type="tel" name="phone" value="<?php echo htmlspecialchars($userData['phone'] ?? ''); ?>" placeholder="Телефон" required>
                        </div>
                        <div class="form-group">
                            <input type="email" name="email" value="<?php echo htmlspecialchars($userData['email'] ?? ''); ?>" placeholder="Email" required>
                        </div>
                        <div class="form-group">
                            <textarea name="address" rows="3" placeholder="Адрес доставки" required></textarea>
                        </div>
                        <div class="form-group">
                            <input type="date" name="delivery_date" required min="<?php echo date('Y-m-d', strtotime('+3 days')); ?>">
                        </div>
                        <div class="form-group">
                            <textarea name="comment" rows="3" placeholder="Комментарий к заказу"></textarea>
                        </div>
                        
                        <h3 style="margin-top: 30px; margin-bottom: 20px;">Способ оплаты</h3>
                        
                        <div class="form-group">
                            <div class="payment-option">
                                <input type="radio" name="payment_method" value="card" id="pay_card" checked>
                                <label for="pay_card"><i class="far fa-credit-card"></i> Банковской картой</label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" name="payment_method" value="cash" id="pay_cash">
                                <label for="pay_cash"><i class="fas fa-money-bill-wave"></i> Наличными при получении</label>
                            </div>
                            <div class="payment-option">
                                <input type="radio" name="payment_method" value="sbp" id="pay_sbp">
                                <label for="pay_sbp"><i class="fas fa-qrcode"></i> СБП</label>
                            </div>
                        </div>
                        
                        <!-- Скрытые поля, куда JS кладет данные корзины -->
                        <input type="hidden" name="cart_items" id="cartItemsInput" value="">
                        <input type="hidden" name="total" id="totalInput" value="">
                        
                        <button type="submit" name="place_order" class="btn" style="width: 100%; margin-top: 30px; padding: 16px;">
                            Подтвердить заказ
                        </button>
                    </form>
                </div>
                
                <div class="contact-info-card" style="height: fit-content;">
                    <h3>Ваш заказ</h3>
                    <div id="checkoutItems"></div>
                    <div id="checkoutTotal"></div>
                </div>
            </div>
        <?php endif; ?>
    </div>
</main>

<script>
// Ждем загрузки страницы
document.addEventListener('DOMContentLoaded', function() {
    const itemsContainer = document.getElementById('checkoutItems');
    const totalContainer = document.getElementById('checkoutTotal');
    const cartItemsInput = document.getElementById('cartItemsInput');

    // Читаем корзину
    let cart = [];
    try {
        const raw = localStorage.getItem('aroma_elite_cart');
        cart = raw ? JSON.parse(raw) : [];
    } catch(e) {
        cart = [];
    }

    // Если корзина пуста - кидаем обратно
    if (cart.length === 0) {
        window.location.href = 'cart.php';
        return;
    }

    let itemsHtml = '';
    let subtotal = 0;
    
    cart.forEach(item => {
        const itemTotal = (parseInt(item.price) || 0) * (parseInt(item.quantity) || 1);
        subtotal += itemTotal;
        itemsHtml += `
            <div class="checkout-item">
                <div class="checkout-item-img">
                    <img src="${item.image}" alt="${item.title}">
                </div>
                <div style="flex-grow: 1;">
                    <div class="checkout-item-name">${item.title}</div>
                    <div class="checkout-item-price">${(parseInt(item.price) || 0).toLocaleString()} ₽</div>
                    <div class="checkout-item-qty">Кол-во: ${item.quantity}</div>
                </div>
            </div>
        `;
    });
    
    const delivery = subtotal > 50000 ? 0 : 500;
    const total = subtotal + delivery;
    
    itemsContainer.innerHTML = itemsHtml;
    totalContainer.innerHTML = `
        <div class="checkout-summary-row">
            <span>Товары</span>
            <span>${subtotal.toLocaleString()} ₽</span>
        </div>
        <div class="checkout-summary-row">
            <span>Доставка</span>
            <span>${delivery === 0 ? 'Бесплатно' : delivery.toLocaleString() + ' ₽'}</span>
        </div>
        <div class="checkout-total-row">
            <span>Итого</span>
            <span>${total.toLocaleString()} ₽</span>
        </div>
    `;
    
    // КРИТИЧЕСКИ ВАЖНО: ПРЯМО ПЕРЕД ОТПРАВКОЙ ВСТАВЛЯЕМ ДАННЫЕ В ФОРМУ
    const form = document.getElementById('checkoutForm');
    form.addEventListener('submit', function(e) {
        cartItemsInput.value = JSON.stringify(cart);
        document.getElementById('totalInput').value = total;
        
        // Если вдруг поле пустое (глюк), останавливаем отправку
        if (cartItemsInput.value === '[]' || cartItemsInput.value === '') {
            e.preventDefault();
            alert('Ошибка: данные корзины потерялись. Обновите страницу (F5).');
        }
    });
});
</script>

<?php require_once 'includes/footer.php'; ?>