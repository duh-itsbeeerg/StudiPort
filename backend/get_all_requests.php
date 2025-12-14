<?php
require_once __DIR__ . '/db.php';
session_start();

header('Content-Type: application/json');

// Only admins can access
if (!isset($_SESSION['user_id']) || ( $_SESSION['role'] ?? '' ) !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT 
            r.id,
            r.document_type,
            r.reason,
            r.status,
            r.created_at,
            u.fullname,
            u.email
        FROM requests r
        JOIN users u ON r.user_id = u.id
        ORDER BY r.created_at DESC
    ");
    $stmt->execute();
    $requests = $stmt->fetchAll(); // already FETCH_ASSOC by default in db.php

    echo json_encode(['requests' => $requests]);
} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database query failed'
        // 'details' => $e->getMessage() // uncomment for debugging
    ]);
}