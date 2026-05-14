<footer>
    <div class="container">
        <div class="footer-content">
            <div class="footer-section">
                <h3>Aroma Elite</h3>
                <p>Премиальная мужская парфюмерия</p>
            </div>
            
            <div class="footer-section">
                <h3>Контакты</h3>
                <p>Санкт-Петербург, Невский пр-т, 88</p>
                <p>+7 (812) 555-33-22</p>
                <p>shop@aromaelite.ru</p>
            </div>
            
            <div class="footer-section">
                <h3>Часы работы</h3>
                <p>Ежедневно: 10:00 - 22:00</p>
            </div>
        </div>
        
        <div class="copyright">
            <p>&copy; 2026 Aroma Elite. Все права защищены.</p>
        </div>
    </div>
</footer>

<script>
    const APP_CONFIG = {
        isLoggedIn: <?php echo isset($_SESSION['user']) ? 'true' : 'false'; ?>,
        user: <?php echo isset($_SESSION['user']) ? json_encode($_SESSION['user']) : 'null'; ?>
    };
</script>
<script src="js/auth.js"></script>
<script src="js/cart.js"></script>
<script src="js/main.js"></script>
</body>
</html>