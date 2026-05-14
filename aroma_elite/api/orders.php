<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

// Проверка авторизации для всех действий кроме проверки
if (!isset($_SESSION['user']) && $action !== 'check') {
    echo json_encode(['success' => false, 'message' => 'Необходима авторизация']);
    exit;
}

switch ($action) {
    case 'create':
        createOrder($pdo);
        break;
    case 'list':
        getUserOrders($pdo);
        break;
    case 'get':
        getOrder($pdo);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
}

function createOrder($pdo) {
    $userId = $_SESSION['user']['id'];
    $items = json_decode($_POST['items'] ?? '[]', true);
    $total = floatval($_POST['total'] ?? 0);
    
    if (empty($items)) {
        echo json_encode(['success' => false, 'message' => 'Корзина пуста']);
        return;
    }
    
    try {
        $pdo->beginTransaction();
        
        // Создаем заказ
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total) VALUES (?, ?)");
        $stmt->execute([$userId, $total]);
        $orderId = $pdo->lastInsertId();
        
        // Добавляем позиции заказа
        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, product_name, product_price, product_image, quantity) VALUES (?, ?, ?, ?, ?, ?)");
        
        foreach ($items as $item) {
            $stmt->execute([
                $orderId,
                $item['id'],
                $item['title'],
                $item['price'],
                $item['image'] ?? null,
                $item['quantity']
            ]);
        }
        
        $pdo->commit();
        
        // Получаем созданный заказ
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ?");
        $stmt->execute([$orderId]);
        $order = $stmt->fetch();
        
        echo json_encode(['success' => true, 'message' => 'Заказ успешно создан', 'order' => $order]);
    } catch (Exception $e) {
        $pdo->rollBack();
        echo json_encode(['success' => false, 'message' => 'Ошибка создания заказа']);
    }
}

function getUserOrders($pdo) {
    $userId = $_SESSION['user']['id'];
    
    try {
        $stmt = $pdo->prepare("
            SELECT o.*, 
                   COUNT(oi.id) as items_count,
                   SUM(oi.quantity) as total_quantity
            FROM orders o
            LEFT JOIN order_items oi ON o.id = oi.order_id
            WHERE o.user_id = ?
            GROUP BY o.id
            ORDER BY o.created_at DESC
        ");
        $stmt->execute([$userId]);
        $orders = $stmt->fetchAll();
        
        // Получаем позиции для каждого заказа
        foreach ($orders as &$order) {
            $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
            $stmt->execute([$order['id']]);
            $order['items'] = $stmt->fetchAll();
        }
        
        echo json_encode(['success' => true, 'orders' => $orders]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
    }
}

function getOrder($pdo) {
    $orderId = intval($_GET['id'] ?? 0);
    $userId = $_SESSION['user']['id'];
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM orders WHERE id = ? AND user_id = ?");
        $stmt->execute([$orderId, $userId]);
        $order = $stmt->fetch();
        
        if (!$order) {
            echo json_encode(['success' => false, 'message' => 'Заказ не найден']);
            return;
        }
        
        $stmt = $pdo->prepare("SELECT * FROM order_items WHERE order_id = ?");
        $stmt->execute([$orderId]);
        $order['items'] = $stmt->fetchAll();
        
        echo json_encode(['success' => true, 'order' => $order]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
    }
}
?>