<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

switch ($action) {
    case 'register':
        registerUser($pdo);
        break;
    case 'login':
        loginUser($pdo);
        break;
    case 'logout':
        logoutUser();
        break;
    case 'check':
        checkAuth();
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
}

function registerUser($pdo) {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $password = $_POST['password'] ?? '';
    
    // Валидация
    if (strlen($name) < 2) {
        echo json_encode(['success' => false, 'message' => 'Имя должно содержать минимум 2 символа']);
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo json_encode(['success' => false, 'message' => 'Некорректный email']);
        return;
    }
    
    if (strlen($password) < 6) {
        echo json_encode(['success' => false, 'message' => 'Пароль должен содержать минимум 6 символов']);
        return;
    }
    
    try {
        // Проверка существующего пользователя
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Пользователь с таким email уже существует']);
            return;
        }
        
        // Создание пользователя
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, phone, password) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $phone, $hashedPassword]);
        
        $userId = $pdo->lastInsertId();
        
        // Получаем данные пользователя
        $stmt = $pdo->prepare("SELECT id, name, email, phone, registration_date FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        $user = $stmt->fetch();
        
        $_SESSION['user'] = $user;
        
        echo json_encode(['success' => true, 'message' => 'Регистрация успешна!', 'user' => $user]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера: ' . $e->getMessage()]);
    }
}

function loginUser($pdo) {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($email) || empty($password)) {
        echo json_encode(['success' => false, 'message' => 'Заполните все поля']);
        return;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, name, email, phone, password, registration_date FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if ($user && password_verify($password, $user['password'])) {
            unset($user['password']);
            $_SESSION['user'] = $user;
            echo json_encode(['success' => true, 'message' => 'Вход выполнен успешно!', 'user' => $user]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Неверный email или пароль']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
    }
}

function logoutUser() {
    unset($_SESSION['user']);
    session_destroy();
    echo json_encode(['success' => true, 'message' => 'Вы вышли из системы']);
}

function checkAuth() {
    if (isset($_SESSION['user'])) {
        echo json_encode(['success' => true, 'user' => $_SESSION['user']]);
    } else {
        echo json_encode(['success' => false]);
    }
}
?>