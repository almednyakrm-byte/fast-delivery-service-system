<?php
require_once 'db.php';

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(['error' => 'You must be logged in to access this resource']);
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
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
    
    // Check if the user is an admin for edits/deletions
    if ($id && $_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource']);
        exit;
    }

    // SQL query structure: Select all customers or a specific customer by id
    if ($id) {
        $stmt = $pdo->prepare('SELECT * FROM customers WHERE id = :id');
        $stmt->bindParam(':id', $id);
        $stmt->execute();
        $customer = $stmt->fetch(PDO::FETCH_ASSOC);
        
        // Output processing: Return the customer data in JSON format
        if ($customer) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($customer);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(['error' => 'Customer not found']);
        }
    } else {
        $stmt = $pdo->prepare('SELECT * FROM customers');
        $stmt->execute();
        $customers = $stmt->fetchAll(PDO::FETCH_ASSOC);
        
        // Output processing: Return the customers data in JSON format
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($customers);
    }
}

// Handle POST requests
if ($method == 'POST') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource']);
        exit;
    }

    // Read inputs using json_decode(file_get_contents('php://input'), true) or $_POST
    $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    // Validate and sanitize the input
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $email = filter_var($data['email'] ?? null, FILTER_VALIDATE_EMAIL);
    $phone = filter_var($data['phone'] ?? null, FILTER_SANITIZE_STRING);

    // Check if the input is valid
    if (!$name || !$email || !$phone) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query structure: Insert a new customer
    $stmt = $pdo->prepare('INSERT INTO customers (name, email, phone) VALUES (:name, :email, :phone)');
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();

    // Output processing: Return the created customer data in JSON format
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Customer created successfully']);
}

// Handle PUT requests
if ($method == 'PUT') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource']);
        exit;
    }

    // Read inputs using json_decode(file_get_contents('php://input'), true) or $_POST
    $data = json_decode(file_get_contents('php://input'), true) ?: $_POST;

    // Validate and sanitize the input
    $id = filter_var($data['id'] ?? null, FILTER_VALIDATE_INT);
    $name = filter_var($data['name'] ?? null, FILTER_SANITIZE_STRING);
    $email = filter_var($data['email'] ?? null, FILTER_VALIDATE_EMAIL);
    $phone = filter_var($data['phone'] ?? null, FILTER_SANITIZE_STRING);

    // Check if the input is valid
    if (!$id || !$name || !$email || !$phone) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query structure: Update a customer
    $stmt = $pdo->prepare('UPDATE customers SET name = :name, email = :email, phone = :phone WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':name', $name);
    $stmt->bindParam(':email', $email);
    $stmt->bindParam(':phone', $phone);
    $stmt->execute();

    // Output processing: Return the updated customer data in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Customer updated successfully']);
}

// Handle DELETE requests
if ($method == 'DELETE') {
    // Check if the user is an admin
    if ($_SESSION['user_role'] != 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'You do not have permission to access this resource']);
        exit;
    }

    // Validate and sanitize the input
    $id = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

    // Check if the input is valid
    if (!$id) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(['error' => 'Invalid input']);
        exit;
    }

    // SQL query structure: Delete a customer
    $stmt = $pdo->prepare('DELETE FROM customers WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Output processing: Return a success message in JSON format
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Customer deleted successfully']);
}