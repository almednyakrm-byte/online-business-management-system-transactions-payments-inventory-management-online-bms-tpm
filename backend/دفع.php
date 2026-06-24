<?php
require_once 'db.php';

// Get user role and ID from session
$userRole = $_SESSION['userRole'];
$userID = $_SESSION['userID'];

// Get input data
$inputData = json_decode(file_get_contents('php://input'), true);

// Handle GET request
if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    // Check if user is logged in
    if (!$userID) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Get all payments
    $stmt = $pdo->prepare('SELECT * FROM دفع');
    $stmt->execute();
    $payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return payments
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($payments);
}

// Handle POST request
elseif ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Check if user is logged in
    if (!$userID) {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['amount']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $amount = filter_var($inputData['amount'], FILTER_SANITIZE_NUMBER_INT);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);

    // Insert new payment
    $stmt = $pdo->prepare('INSERT INTO دفع (amount, description) VALUES (:amount, :description)');
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return new payment
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Payment created successfully']);
}

// Handle PUT request
elseif ($_SERVER['REQUEST_METHOD'] === 'PUT') {
    // Check if user is logged in and has admin role
    if (!$userID || $userRole !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id']) || !isset($inputData['amount']) || !isset($inputData['description'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);
    $amount = filter_var($inputData['amount'], FILTER_SANITIZE_NUMBER_INT);
    $description = filter_var($inputData['description'], FILTER_SANITIZE_STRING);

    // Update payment
    $stmt = $pdo->prepare('UPDATE دفع SET amount = :amount, description = :description WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':amount', $amount);
    $stmt->bindParam(':description', $description);
    $stmt->execute();

    // Return updated payment
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Payment updated successfully']);
}

// Handle DELETE request
elseif ($_SERVER['REQUEST_METHOD'] === 'DELETE') {
    // Check if user is logged in and has admin role
    if (!$userID || $userRole !== 'admin') {
        http_response_code(401);
        echo json_encode(['error' => 'Unauthorized']);
        exit;
    }

    // Validate input data
    if (!isset($inputData['id'])) {
        http_response_code(400);
        echo json_encode(['error' => 'Invalid request data']);
        exit;
    }

    // Sanitize input data
    $id = filter_var($inputData['id'], FILTER_SANITIZE_NUMBER_INT);

    // Delete payment
    $stmt = $pdo->prepare('DELETE FROM دفع WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return deleted payment
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(['message' => 'Payment deleted successfully']);
}

// Return error for invalid request method
else {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
}