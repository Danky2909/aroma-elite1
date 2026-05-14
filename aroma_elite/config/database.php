<?php
// --- ТВОИ НАСТРОЙКИ БАЗЫ ДАННЫХ ---
define('DB_HOST', 'localhost');
define('DB_NAME', 'aroma_elite_3'); // Твое реальное имя БД
define('DB_USER', 'root');
define('DB_PASS', '');

/**
 * Функция подключения к БД
 */
function getDBConnection() {
    // 1. ИСПРАВЛЕНИЕ: Добавили static. 
    // Теперь БД подключается 1 раз за загрузку страницы, а не 10 раз.
    static $pdo = null;

    if ($pdo === null) {
        try {
            $pdo = new PDO(
                "mysql:host=" . DB_HOST . ";dbname=" . DB_NAME . ";charset=utf8mb4",
                DB_USER,
                DB_PASS,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            // 2. ИСПРАВЛЕНИЕ: die() вместо return null.
            // Если вернуть null, сайт просто покажет белый экран. 
            // А die() сразу напишет причину ошибки (удобно при разработке).
            die("Ошибка подключения к БД: " . $e->getMessage());
        }
    }

    return $pdo;
}

// 3. ИСПРАВЛЕНИЕ: Удалили session_start() отсюда!
// Сессия должна запускаться ОДИН раз в самом начале сайта.
// За это отвечает твой includes/header.php. 
// Если оставить сессию тут, нарушается логика архитектуры.
?>