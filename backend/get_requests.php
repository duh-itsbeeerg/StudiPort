<?php
require_once __DIR__ . '/db.php';
session_start();

header('Content-Type: application/json');

// Only allow students
if (!isset($_SESSION['user_id']) || ( $_SESSION['role'] ?? '' ) !== 'student') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT id, document_type, reason, status, created_at
        FROM requests
        WHERE user_id = :uid
        ORDER BY created_at DESC
    ");
    $stmt->execute(['uid' => $_SESSION['user_id']]);
    $requests = $stmt->fetchAll(); // FETCH_ASSOC is default from db.php

    echo json_encode(['requests' => $requests]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database query failed'
        // 'details' => $e->getMessage() // uncomment for debugging if needed
    ]);
}