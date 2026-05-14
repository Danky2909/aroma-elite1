<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$isLoggedIn = isset($_SESSION['user']);
$user = $_SESSION['user'] ?? null;

$currentPage = basename($_SERVER['PHP_SELF']);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aroma Elite - <?php echo $pageTitle ?? 'Мужская парфюмерия'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
</head>
<body>
    <header>
        <div class="container header-container">
            <a href="index.php" class="logo">AROMA <span>ELITE</span></a>
            
            <nav>
                <ul>
                    <li><a href="index.php" class="<?php echo $currentPage == 'index.php' ? 'active' : ''; ?>">Главная</a></li>
                    <li><a href="catalog.php" class="<?php echo $currentPage == 'catalog.php' ? 'active' : ''; ?>">Каталог</a></li>
                    <li><a href="about.php" class="<?php echo $currentPage == 'about.php' ? 'active' : ''; ?>">О нас</a></li>
                    <li><a href="contact.php" class="<?php echo $currentPage == 'contact.php' ? 'active' : ''; ?>">Контакты</a></li>
                    <li><a href="cart.php" class="cart-icon <?php echo $currentPage == 'cart.php' ? 'active' : ''; ?>">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </a></li>
                    <li class="user-icon-container" id="userIconContainer">
                        <?php if ($isLoggedIn): ?>
                            <a href="profile.php" title="Личный кабинет">
                                <i class="fas fa-user-circle"></i>
                            </a>
                        <?php else: ?>
                            <a href="#" id="authTrigger" title="Войти">
                                <i class="fas fa-user"></i>
                            </a>
                        <?php endif; ?>
                    </li>
                </ul>
            </nav>
        </div>
    </header>