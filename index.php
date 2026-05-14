<?php
$pageTitle = 'Главная';
require_once 'includes/header.php';
require_once 'config/database.php';

$pdo = getDBConnection();
?>

<main>
    <!-- Hero секция -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">
                <h1>AROMA ELITE</h1>
                <p class="hero-subtitle">Премиальная мужская парфюмерия</p>
                <p class="hero-description">Откройте для себя мир благородных ароматов от лучших мировых брендов</p>
                <a href="catalog.php" class="btn">Исследовать ароматы</a>
            </div>
        </div>
    </section>

    <!-- Бренды -->
    <div class="container">
        <div class="brands-section">
            <h2 class="section-title">Наши бренды</h2>
            <div class="brands-grid">
                <div class="brand-item">DIOR</div>
                <div class="brand-item">TOM FORD</div>
                <div class="brand-item">CHANEL</div>
                <div class="brand-item">VALENTINO</div>
                <div class="brand-item">MFK</div>
                <div class="brand-item">BOONTHESHOP</div>
            </div>
        </div>
    </div>

    <!-- Преимущества -->
    <div class="container">
        <div class="features-section">
            <div class="feature">
                <i class="fas fa-shipping-fast"></i>
                <h3>Быстрая доставка</h3>
                <p>По Санкт-Петербургу за 1 день, по России от 3 дней</p>
            </div>
            <div class="feature">
                <i class="fas fa-gem"></i>
                <h3>100% Оригинал</h3>
                <p>Только оригинальная парфюмерия с серийными номерами</p>
            </div>
            <div class="feature">
                <i class="fas fa-hand-holding-heart"></i>
                <h3>Помощь с выбором</h3>
                <p>Наши консультанты помогут подобрать идеальный аромат</p>
            </div>
            <div class="feature">
                <i class="fas fa-gift"></i>
                <h3>Подарочная упаковка</h3>
                <p>Красивая упаковка для ваших близких</p>
            </div>
        </div>
    </div>

    <!-- Цитата -->
    <div class="container">
        <div class="quote-section">
            <div class="quote">
                <i class="fas fa-quote-left"></i>
                <p>Аромат — это невидимая деталь вашего образа, которая запоминается первой</p>
                <span>— Основатель Aroma Elite</span>
            </div>
        </div>
    </div>
</main>

<style>
.brands-section {
    margin-bottom: 60px;
}

.brands-grid {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 25px;
}

.brand-item {
    font-size: 16px;
    font-weight: 600;
    color: #ffffff;
    background: #0a0a0a;
    padding: 10px 28px;
    border-radius: 50px;
    border: 1px solid #333;
    letter-spacing: 1px;
    transition: all 0.3s;
}

.brand-item:hover {
    border-color: #ffffff;
    transform: translateY(-3px);
}

.features-section {
    display: grid;
    grid-template-columns: repeat(4, 1fr);
    gap: 30px;
    margin: 60px 0;
    text-align: center;
}

.feature {
    background: #0a0a0a;
    padding: 30px 20px;
    border-radius: 15px;
    border: 1px solid #222;
    transition: all 0.3s;
}

.feature:hover {
    transform: translateY(-5px);
    border-color: #444;
}

.feature i {
    font-size: 42px;
    color: #ffffff;
    margin-bottom: 15px;
}

.feature h3 {
    font-size: 18px;
    margin-bottom: 10px;
    color: #ffffff;
}

.feature p {
    color: #888;
    font-size: 13px;
    line-height: 1.5;
}

.quote-section {
    margin: 60px 0 80px;
}

.quote {
    text-align: center;
    max-width: 700px;
    margin: 0 auto;
    padding: 50px;
    background: #0a0a0a;
    border-radius: 20px;
    border: 1px solid #333;
}

.quote i {
    font-size: 36px;
    color: #ffffff;
    margin-bottom: 20px;
    opacity: 0.5;
}

.quote p {
    font-size: 22px;
    color: #ffffff;
    font-style: italic;
    margin-bottom: 20px;
    line-height: 1.5;
}

.quote span {
    color: #888;
    font-size: 14px;
}

.hero-content {
    max-width: 700px;
    margin: 0 auto;
}

.hero-subtitle {
    font-size: 20px;
    color: #aaaaaa;
    letter-spacing: 3px;
    margin-bottom: 15px;
}

.hero-description {
    font-size: 16px;
    margin-bottom: 30px;
    color: #ccc;
}

@media (max-width: 1024px) {
    .features-section {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    .features-section {
        grid-template-columns: 1fr;
        gap: 20px;
    }
    
    .brands-grid {
        gap: 15px;
    }
    
    .brand-item {
        font-size: 13px;
        padding: 8px 20px;
    }
    
    .quote p {
        font-size: 18px;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>