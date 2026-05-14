<?php
header('Content-Type: application/json');
require_once '../config/database.php';

$pdo = getDBConnection();
$action = $_GET['action'] ?? '';

switch ($action) {
    case 'list':
        getProducts($pdo);
        break;
    case 'get':
        getProduct($pdo);
        break;
    default:
        echo json_encode(['success' => false, 'message' => 'Неизвестное действие']);
}

function getProducts($pdo) {
    try {
        $stmt = $pdo->prepare("SELECT id, name, price, image, short_description FROM products WHERE is_active = 1 ORDER BY id");
        $stmt->execute();
        $products = $stmt->fetchAll();
        echo json_encode(['success' => true, 'products' => $products]);
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
    }
}

function getProduct($pdo) {
    $id = intval($_GET['id'] ?? 0);
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND is_active = 1");
        $stmt->execute([$id]);
        $product = $stmt->fetch();
        
        if ($product) {
            echo json_encode(['success' => true, 'product' => $product]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Товар не найден']);
        }
    } catch (PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Ошибка сервера']);
    }
}
?>