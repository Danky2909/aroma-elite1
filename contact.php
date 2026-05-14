<?php
$pageTitle = 'Контакты';
require_once 'includes/header.php';
?>

<main>
    <div class="container">
        <h2 class="section-title">Контакты</h2>
        
        <div class="contacts-container">
            <div class="contact-info-card">
                <h3>Наш шоурум</h3>
                <p><i class="fas fa-map-marker-alt"></i> Санкт-Петербург, Невский пр-т, д. 88</p>
                <p><i class="fas fa-phone"></i> +7 (812) 555-33-22</p>
                <p><i class="fas fa-envelope"></i> shop@aromaelite.ru</p>
                <p><i class="fas fa-clock"></i> Ежедневно: 10:00 - 22:00</p>
                
                <div class="social-links">
                    <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                    <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                </div>
            </div>
            
            <div class="contact-form">
                <h3>Есть вопросы?</h3>
                <form method="POST">
                    <div class="form-group">
                        <input type="text" name="name" placeholder="Ваше имя" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Ваш email" required>
                    </div>
                    <div class="form-group">
                        <input type="tel" name="phone" placeholder="Ваш телефон">
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Ваше сообщение" rows="5" required></textarea>
                    </div>
                    <button type="submit" class="btn">Отправить</button>
                </form>
            </div>
        </div>
        
        <div class="map-container">
            <h3>Мы на карте</h3>
            <div id="map" style="width: 100%; height: 400px; background: #1a1a1a; border-radius: 15px;"></div>
        </div>
    </div>
</main>

<!-- Яндекс Карты (рабочая версия) -->
<script src="https://api-maps.yandex.ru/2.1/?lang=ru_RU" type="text/javascript"></script>
<script>
    ymaps.ready(init);
    
    function init() {
        // Санкт-Петербург, Невский проспект 88
        var myMap = new ymaps.Map("map", {
            center: [59.9343, 30.3351],
            zoom: 16,
            controls: ['zoomControl', 'fullscreenControl']
        });
        
        var myPlacemark = new ymaps.Placemark([59.9343, 30.3351], {
            hintContent: 'Aroma Elite',
            balloonContent: '<strong>Aroma Elite</strong><br>Санкт-Петербург, Невский пр-т, 88<br>+7 (812) 555-33-22'
        }, {
            preset: 'islands#blackDotIcon',
            iconColor: '#ffffff'
        });
        
        myMap.geoObjects.add(myPlacemark);
    }
</script>

<?php require_once 'includes/footer.php'; ?>