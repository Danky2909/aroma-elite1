<?php
 $pageTitle = 'Корзина';
require_once 'includes/header.php';
?>

<main>
    <div class="container">
        <h2 class="section-title">Корзина</h2>
        
        <div class="cart-container" id="cartContainerBlock" style="display: none;">
            <div class="cart-items" id="cartItemsBlock"></div>
            
            <div class="cart-summary">
                <div class="cart-total">
                    Итого: <span class="total-price" id="cartTotalPrice">0</span> ₽
                </div>
                <div class="cart-actions">
                    <a href="catalog.php" class="btn continue-shopping">
                        <i class="fas fa-arrow-left"></i> Продолжить
                    </a>
                    <button class="btn" id="checkout-btn">Оформить заказ</button>
                </div>
            </div>
        </div>
        
        <div class="cart-empty" id="cartEmptyBlock" style="display: none;">
            <p><i class="fas fa-shopping-bag cart-empty-icon"></i></p>
            <p class="cart-empty-title">Корзина пуста</p>
            <p class="cart-empty-subtitle">Добавьте ароматы из каталога</p>
            <a href="catalog.php" class="btn">В каталог</a>
        </div>
    </div>
</main>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cartContainer = document.getElementById('cartContainerBlock');
    const cartEmpty = document.getElementById('cartEmptyBlock');
    const cartItemsContainer = document.getElementById('cartItemsBlock');
    const cartTotal = document.getElementById('cartTotalPrice');
    const checkoutBtn = document.getElementById('checkout-btn');
    
    // Локальная функция для этой страницы, чтобы не зависеть от внешних файлов
    function getLocalCart() {
        try {
            const cart = localStorage.getItem('aroma_elite_cart');
            return cart ? JSON.parse(cart) : [];
        } catch (e) {
            return [];
        }
    }

    function saveLocalCart(cart) {
        localStorage.setItem('aroma_elite_cart', JSON.stringify(cart));
        const totalItems = cart.reduce((sum, item) => sum + (parseInt(item.quantity) || 1), 0);
        const cartCount = document.getElementById('cartCount');
        if (cartCount) cartCount.textContent = totalItems;
    }
    
    function renderCart() {
        const cart = getLocalCart();
        
        if (cart.length === 0) {
            cartContainer.style.display = 'none';
            cartEmpty.style.display = 'block';
            return;
        }
        
        cartContainer.style.display = 'block';
        cartEmpty.style.display = 'none';
        cartItemsContainer.innerHTML = '';
        let total = 0;
        
        cart.forEach(function(item, index) {
            const itemTotal = (parseInt(item.price) || 0) * (parseInt(item.quantity) || 1);
            total += itemTotal;
            
            const cartItem = document.createElement('div');
            cartItem.className = 'cart-item';
            cartItem.innerHTML = `
                <div class="cart-item-img">
                    <img src="${item.image}" alt="${item.title}">
                </div>
                <div class="cart-item-info">
                    <h4 class="cart-item-title">${item.title}</h4>
                    <p class="cart-item-price">${(parseInt(item.price) || 0).toLocaleString()} ₽</p>
                    <div class="cart-item-quantity">
                        <button class="quantity-btn minus" data-index="${index}">-</button>
                        <input type="number" class="quantity-input" value="${item.quantity}" min="1" data-index="${index}">
                        <button class="quantity-btn plus" data-index="${index}">+</button>
                        <span class="cart-item-total">${itemTotal.toLocaleString()} ₽</span>
                    </div>
                </div>
                <div class="cart-item-remove" data-index="${index}">
                    <i class="fas fa-times"></i>
                </div>
            `;
            cartItemsContainer.appendChild(cartItem);
        });
        
        cartTotal.textContent = total.toLocaleString();
        
        cartItemsContainer.querySelectorAll('.cart-item-remove').forEach(function(btn) {
            btn.addEventListener('click', function() {
                let cart = getLocalCart();
                cart.splice(this.getAttribute('data-index'), 1);
                saveLocalCart(cart);
                renderCart();
            });
        });
        
        cartItemsContainer.querySelectorAll('.quantity-btn.minus').forEach(function(btn) {
            btn.addEventListener('click', function() {
                let cart = getLocalCart();
                const idx = this.getAttribute('data-index');
                if (cart[idx] && cart[idx].quantity > 1) {
                    cart[idx].quantity--;
                    saveLocalCart(cart);
                    renderCart();
                }
            });
        });
        
        cartItemsContainer.querySelectorAll('.quantity-btn.plus').forEach(function(btn) {
            btn.addEventListener('click', function() {
                let cart = getLocalCart();
                const idx = this.getAttribute('data-index');
                if (cart[idx]) {
                    cart[idx].quantity++;
                    saveLocalCart(cart);
                    renderCart();
                }
            });
        });
        
        cartItemsContainer.querySelectorAll('.quantity-input').forEach(function(input) {
            input.addEventListener('change', function() {
                let cart = getLocalCart();
                const idx = this.getAttribute('data-index');
                const val = parseInt(this.value);
                if (cart[idx] && val >= 1) {
                    cart[idx].quantity = val;
                    saveLocalCart(cart);
                    renderCart();
                } else {
                    this.value = cart[idx] ? cart[idx].quantity : 1;
                }
            });
        });
    }
    
    if (checkoutBtn) {
        checkoutBtn.addEventListener('click', function() {
            const cart = getLocalCart();
            if (cart.length === 0) {
                alert('Корзина пуста');
                return;
            }

            <?php if (!isset($_SESSION['user'])): ?>
                alert('Для оформления заказа необходимо войти');
                if (typeof window.authManager !== 'undefined' && window.authManager) {
                    window.authManager.showLoginForm();
                }
            <?php else: ?>
                window.location.href = 'checkout.php';
            <?php endif; ?>
        });
    }
    
    renderCart();
});
</script>

<?php require_once 'includes/footer.php'; ?>