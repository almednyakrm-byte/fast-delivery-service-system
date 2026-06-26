<?php
require_once 'db.php';

// Get the user role from the session
$userRole = $_SESSION['userRole'];

// Check if the user is logged in
if (!isset($_SESSION['loggedIn']) || !$_SESSION['loggedIn']) {
    http_response_code(401);
    header('Content-Type: application/json');
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get the request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET requests
if ($method === 'GET') {
    // Get the payment ID from the URL query parameter
    $paymentId = $_GET['id'] ?? null;

    // Check if the user is an admin to allow edits/deletions
    if ($userRole !== 'admin' && ($paymentId || $paymentId === 0)) {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Select all payments or a single payment by ID
    if ($paymentId) {
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id');
        $stmt->bindParam(':id', $paymentId);
        $stmt->execute();
        $payment = $stmt->fetch();
        if ($payment) {
            http_response_code(200);
            header('Content-Type: application/json');
            echo json_encode($payment);
        } else {
            http_response_code(404);
            header('Content-Type: application/json');
            echo json_encode(array('error' => 'Payment not found'));
        }
    } else {
        $stmt = $pdo->prepare('SELECT * FROM payments');
        $stmt->execute();
        $payments = $stmt->fetchAll();
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode($payments);
    }
} elseif ($method === 'POST') {
    // Read the input data from the request body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($inputData['amount']) || !isset($inputData['description'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize the input data
    $amount = filter_var($inputData['amount'], FILTER_SANITIZE_NUMBER_INT);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);

    // Insert a new payment
    $stmt = $pdo->prepare('INSERT INTO payments (amount, description) VALUES (:amount, :description)');
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    if ($stmt->execute()) {
        http_response_code(201);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Payment created successfully'));
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Failed to create payment'));
    }
} elseif ($method === 'PUT') {
    // Get the payment ID from the URL query parameter
    $paymentId = $_GET['id'] ?? null;

    // Check if the user is an admin to allow edits
    if ($userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Read the input data from the request body
    $inputData = json_decode(file_get_contents('php://input'), true);

    // Validate the input data
    if (!isset($inputData['amount']) || !isset($inputData['description'])) {
        http_response_code(400);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Invalid request data'));
        exit;
    }

    // Sanitize the input data
    $amount = filter_var($inputData['amount'], FILTER_SANITIZE_NUMBER_INT);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);

    // Update a payment
    $stmt = $pdo->prepare('UPDATE payments SET amount = :amount, description = :description WHERE id = :id');
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':id', $paymentId);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Payment updated successfully'));
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Failed to update payment'));
    }
} elseif ($method === 'DELETE') {
    // Get the payment ID from the URL query parameter
    $paymentId = $_GET['id'] ?? null;

    // Check if the user is an admin to allow deletions
    if ($userRole !== 'admin') {
        http_response_code(403);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Delete a payment
    $stmt = $pdo->prepare('DELETE FROM payments WHERE id = :id');
    $stmt->bindParam(':id', $paymentId);
    if ($stmt->execute()) {
        http_response_code(200);
        header('Content-Type: application/json');
        echo json_encode(array('message' => 'Payment deleted successfully'));
    } else {
        http_response_code(500);
        header('Content-Type: application/json');
        echo json_encode(array('error' => 'Failed to delete payment'));
    }
}