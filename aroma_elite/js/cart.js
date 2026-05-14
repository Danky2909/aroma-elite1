// Автоматически удаляем старый мусор от прошлой версии, если он остался в браузере
if (localStorage.getItem('luxe_bridal_cart')) {
    localStorage.removeItem('luxe_bridal_cart');
}

const CART_KEY = 'aroma_elite_cart';

function getCart() {
    try {
        const cart = localStorage.getItem(CART_KEY);
        return cart ? JSON.parse(cart) : [];
    } catch (e) {
        return [];
    }
}

function saveCart(cart) {
    localStorage.setItem(CART_KEY, JSON.stringify(cart));
    updateCartCounter();
}

function updateCartCounter() {
    const cart = getCart();
    const totalItems = cart.reduce((sum, item) => sum + (parseInt(item.quantity) || 1), 0);
    const cartCount = document.getElementById('cartCount');
    if (cartCount) {
        cartCount.textContent = totalItems;
    }
}

function addToCart(productId, productName, productPrice, productImage) {
    let cart = getCart();
    let found = false;
    
    for (let i = 0; i < cart.length; i++) {
        if (String(cart[i].id) === String(productId)) {
            cart[i].quantity += 1;
            found = true;
            break;
        }
    }
    
    if (!found) {
        cart.push({
            id: String(productId),
            image: productImage || '',
            title: productName || 'Товар',
            price: parseInt(productPrice) || 0,
            quantity: 1
        });
    }
    
    saveCart(cart);
    
    // Уведомление
    if (typeof window.authManager !== 'undefined' && window.authManager && typeof window.authManager.showGlobalMessage === 'function') {
        window.authManager.showGlobalMessage('Товар добавлен в корзину', 'success');
    } else {
        alert('Товар добавлен в корзину!');
    }
}

document.addEventListener('DOMContentLoaded', function() {
    updateCartCounter();
    
    document.querySelectorAll('.add-to-cart').forEach(function(button) {
        button.addEventListener('click', function(e) {
            e.stopPropagation();
            e.preventDefault();
            
            const product = this.closest('.product');
            if (!product) return;
            
            const productId = product.getAttribute('data-id');
            const titleEl = product.querySelector('.product-title');
            const priceEl = product.querySelector('.product-price');
            const imgEl = product.querySelector('.product-img img');
            
            const productName = titleEl ? titleEl.textContent.trim() : 'Товар';
            const priceText = priceEl ? priceEl.textContent.trim().replace(/[^\d]/g, '') : '0';
            const productPrice = parseInt(priceText) || 0;
            const productImage = imgEl ? imgEl.src : '';
            
            addToCart(productId, productName, productPrice, productImage);
            
            const originalText = this.textContent;
            this.textContent = 'Добавлено!';
            this.style.backgroundColor = '#ffffff';
            this.style.color = '#000000';
            
            const btn = this;
            setTimeout(function() {
                btn.textContent = originalText;
                btn.style.backgroundColor = '';
                btn.style.color = '';
            }, 1500);
        });
    });
});