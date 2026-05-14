<?php
$pageTitle = 'Каталог';
require_once 'includes/header.php';
require_once 'config/database.php';

$pdo = getDBConnection();
$products = [];
if ($pdo) {
    $stmt = $pdo->prepare("SELECT * FROM products WHERE is_active = 1 ORDER BY id");
    $stmt->execute();
    $products = $stmt->fetchAll();
}
?>

<main>
    <div class="container">
        <h2 class="section-title">Каталог ароматов</h2>
        <div class="products">
            <?php foreach ($products as $product): ?>
            <div class="product" data-id="<?php echo $product['id']; ?>">
                <div class="product-img">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['name']); ?>">
                </div>
                <div class="product-info">
                    <h3 class="product-title"><?php echo htmlspecialchars($product['name']); ?></h3>
                    <p class="product-brand"><?php echo htmlspecialchars($product['brand']); ?></p>
                    <p class="product-short-description"><?php echo htmlspecialchars($product['short_description']); ?></p>
                    <p class="product-price"><?php echo number_format($product['price'], 0, '', ' '); ?></p>
                    <button class="add-to-cart">В корзину</button>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>
    
    <div class="modal-overlay" id="productModal"></div>
    <div class="modal-container" id="modalContainer">
        <button class="modal-close" id="modalClose">&times;</button>
        <div class="modal-content" id="modalContent"></div>
    </div>
</main>

<script>
    const productsData = <?php 
        $productsData = [];
        foreach ($products as $p) {
            $productsData[$p['id']] = [
                'name' => $p['name'],
                'brand' => $p['brand'],
                'price' => $p['price'],
                'image' => $p['image'],
                'description' => $p['description'],
                'volume_ml' => $p['volume_ml'] ?? 100,
                'fragrance_type' => $p['fragrance_type'] ?? '—'
            ];
        }
        echo json_encode($productsData);
    ?>;
    
    function openProductModal(productId) {
        const product = productsData[productId];
        if (!product) return;
        
        const modalOverlay = document.getElementById('productModal');
        const modalContainer = document.getElementById('modalContainer');
        const modalContent = document.getElementById('modalContent');
        
        modalContent.innerHTML = `
            <div class="modal-product">
                <div class="modal-product-images">
                    <div class="main-image">
                        <img src="${product.image}" alt="${product.name}">
                    </div>
                </div>
                <div class="modal-product-info">
                    <h2 class="modal-product-title">${product.name}</h2>
                    <p style="color: #aaa; margin-bottom: 10px;">${product.brand}</p>
                    <p class="modal-product-price">${Number(product.price).toLocaleString()} ₽</p>
                    
                    <div class="modal-description">
                        <h3 style="color: #d4af37; margin-bottom: 10px;">Описание</h3>
                        <p style="color: #ccc;">${product.description}</p>
                    </div>
                    
                    <div class="modal-details" style="margin-top: 20px;">
                        <h3 style="color: #d4af37; margin-bottom: 10px;">Характеристики</h3>
                        <ul style="list-style: none; color: #ccc;">
                            <li><strong style="color: #d4af37;">Объем:</strong> ${product.volume_ml} мл</li>
                            <li><strong style="color: #d4af37;">Тип аромата:</strong> ${product.fragrance_type}</li>
                        </ul>
                    </div>
                    
                    <div class="modal-actions">
                        <button class="btn modal-add-to-cart" data-id="${productId}">
                            Добавить в корзину
                        </button>
                        <button class="btn continue-btn" id="continueBtn">
                            Продолжить
                        </button>
                    </div>
                </div>
            </div>
        `;
        
        document.body.style.overflow = 'hidden';
        modalOverlay.style.display = 'block';
        modalOverlay.classList.add('active');
        modalContainer.classList.add('active');
        
        const addBtn = modalContent.querySelector('.modal-add-to-cart');
        addBtn.addEventListener('click', function() {
            if (typeof addToCart === 'function') {
                addToCart(productId, `${product.name} (${product.brand})`, product.price, product.image);
            }
            this.textContent = 'Добавлено!';
            setTimeout(() => closeModal(), 800);
        });
        
        const continueBtn = modalContent.querySelector('#continueBtn');
        continueBtn.addEventListener('click', closeModal);
    }
    
    function closeModal() {
        const modalOverlay = document.getElementById('productModal');
        const modalContainer = document.getElementById('modalContainer');
        const modalContent = document.getElementById('modalContent');
        
        modalContainer.classList.remove('active');
        modalOverlay.classList.remove('active');
        
        setTimeout(() => {
            modalOverlay.style.display = 'none';
            document.body.style.overflow = 'auto';
            modalContent.innerHTML = '';
        }, 300);
    }
    
    document.querySelectorAll('.product').forEach(product => {
        product.addEventListener('click', function(e) {
            if (e.target.closest('.add-to-cart')) return;
            const productId = this.getAttribute('data-id');
            if (productId) openProductModal(productId);
        });
    });
    
    document.addEventListener('DOMContentLoaded', function() {
        const modalOverlay = document.getElementById('productModal');
        const modalClose = document.getElementById('modalClose');
        
        if (modalClose) modalClose.addEventListener('click', closeModal);
        if (modalOverlay) {
            modalOverlay.addEventListener('click', function(e) {
                if (e.target === modalOverlay) closeModal();
            });
        }
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape' && modalOverlay?.classList.contains('active')) closeModal();
        });
    });
</script>

<?php require_once 'includes/footer.php'; ?>