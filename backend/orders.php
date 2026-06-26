<?php
require_once 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Initialize the database connection
$pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME, DB_USER, DB_PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Handle GET requests
if ($method == 'GET') {
    // Validate and sanitize the input
    $orderId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($orderId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid order ID']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('SELECT * FROM orders WHERE id = :id');
    $stmt->bindParam(':id', $orderId);

    // Execute the query
    $stmt->execute();

    // Process the output
    $order = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($order === false) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($order);
    exit;
}

// Handle POST requests
if ($method == 'POST') {
    // Get the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $customerId = filter_var($data['customer_id'] ?? null, FILTER_VALIDATE_INT);
    $productId = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
    $quantity = filter_var($data['quantity'] ?? null, FILTER_VALIDATE_INT);
    if ($customerId === false || $productId === false || $quantity === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('INSERT INTO orders (customer_id, product_id, quantity) VALUES (:customer_id, :product_id, :quantity)');
    $stmt->bindParam(':customer_id', $customerId);
    $stmt->bindParam(':product_id', $productId);
    $stmt->bindParam(':quantity', $quantity);

    // Execute the query
    $stmt->execute();

    // Process the output
    $orderId = $pdo->lastInsertId();
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['id' => $orderId]);
    exit;
}

// Handle PUT requests
if ($method == 'PUT') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get the input data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate and sanitize the input
    $orderId = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $customerId = filter_var($data['customer_id'] ?? null, FILTER_VALIDATE_INT);
    $productId = filter_var($data['product_id'] ?? null, FILTER_VALIDATE_INT);
    $quantity = filter_var($data['quantity'] ?? null, FILTER_VALIDATE_INT);
    if ($orderId === false || $customerId === false || $productId === false || $quantity === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input data']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('UPDATE orders SET customer_id = :customer_id, product_id = :product_id, quantity = :quantity WHERE id = :id');
    $stmt->bindParam(':id', $orderId);
    $stmt->bindParam(':customer_id', $customerId);
    $stmt->bindParam(':product_id', $productId);
    $stmt->bindParam(':quantity', $quantity);

    // Execute the query
    $stmt->execute();

    // Process the output
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Order updated successfully']);
    exit;
}

// Handle DELETE requests
if ($method == 'DELETE') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Forbidden']);
        exit;
    }

    // Get the input data
    $orderId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    if ($orderId === false) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid order ID']);
        exit;
    }

    // Prepare the SQL query
    $stmt = $pdo->prepare('DELETE FROM orders WHERE id = :id');
    $stmt->bindParam(':id', $orderId);

    // Execute the query
    $stmt->execute();

    // Process the output
    if ($stmt->rowCount() === 0) {
        http_response_code(404);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Order not found']);
        exit;
    }

    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Order deleted successfully']);
    exit;
}

// Handle invalid request methods
http_response_code(405);
header('Content-Type: application/json');
echo json_encode(['error' => 'Method not allowed']);
exit;