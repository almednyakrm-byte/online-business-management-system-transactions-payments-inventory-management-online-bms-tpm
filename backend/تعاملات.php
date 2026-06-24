<?php
require_once 'db.php';

// Get user data from session
$user = $_SESSION['user'];

// Check if user is logged in
if (!$user) {
    http_response_code(401);
    echo json_encode(array('error' => 'Unauthorized'));
    exit;
}

// Get request method
$method = $_SERVER['REQUEST_METHOD'];

// Handle GET request
if ($method === 'GET') {
    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get all transactions
    $stmt = $pdo->prepare('SELECT * FROM تعاملات');
    $stmt->execute();
    $transactions = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return transactions
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode($transactions);
    exit;
}

// Handle POST request
if ($method === 'POST') {
    // Get JSON data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate data
    if (!isset($data['description']) || !isset($data['amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize data
    $description = $pdo->quote($data['description']);
    $amount = $pdo->quote($data['amount']);

    // Insert transaction
    $stmt = $pdo->prepare('INSERT INTO تعاملات (description, amount) VALUES (:description, :amount)');
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':amount', $amount);
    $stmt->execute();

    // Return transaction ID
    http_response_code(201);
    header('Content-Type: application/json');
    echo json_encode(array('id' => $pdo->lastInsertId()));
    exit;
}

// Handle PUT request
if ($method === 'PUT') {
    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get JSON data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate data
    if (!isset($data['id']) || !isset($data['description']) || !isset($data['amount'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize data
    $id = $data['id'];
    $description = $pdo->quote($data['description']);
    $amount = $pdo->quote($data['amount']);

    // Update transaction
    $stmt = $pdo->prepare('UPDATE تعاملات SET description = :description, amount = :amount WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->bindParam(':description', $description);
    $stmt->bindParam(':amount', $amount);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Transaction updated successfully'));
    exit;
}

// Handle DELETE request
if ($method === 'DELETE') {
    // Check if user is admin
    if ($user['role'] !== 'admin') {
        http_response_code(403);
        echo json_encode(array('error' => 'Forbidden'));
        exit;
    }

    // Get JSON data
    $data = json_decode(file_get_contents('php://input'), true);

    // Validate data
    if (!isset($data['id'])) {
        http_response_code(400);
        echo json_encode(array('error' => 'Invalid request'));
        exit;
    }

    // Sanitize data
    $id = $data['id'];

    // Delete transaction
    $stmt = $pdo->prepare('DELETE FROM تعاملات WHERE id = :id');
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // Return success message
    http_response_code(200);
    header('Content-Type: application/json');
    echo json_encode(array('message' => 'Transaction deleted successfully'));
    exit;
}