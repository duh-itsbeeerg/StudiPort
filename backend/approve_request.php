<?php
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json');

// Admin check
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode(['error' => 'Unauthorized']);
    exit;
}

// Only POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'Method not allowed']);
    exit;
}

$request_id = (int)($_POST['request_id'] ?? 0);
$status     = strtolower($_POST['status'] ?? '');

if ($request_id <= 0 || !in_array($status, ['approved', 'rejected'], true)) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid request']);
    exit;
}

try {
    // 1️⃣ Get request + student user
    $info = $pdo->prepare("
        SELECT r.user_id, u.fullname, r.document_type
        FROM requests r
        JOIN users u ON u.id = r.user_id
        WHERE r.id = :id
    ");
    $info->execute(['id' => $request_id]);
    $data = $info->fetch(PDO::FETCH_ASSOC);

    if (!$data) {
        throw new Exception('Request not found');
    }

    // 2️⃣ Update request status
    $stmt = $pdo->prepare("
        UPDATE requests
        SET status = :status, updated_at = CURRENT_TIMESTAMP
        WHERE id = :id
    ");
    $stmt->execute([
        'status' => $status,
        'id'     => $request_id
    ]);

    if ($stmt->rowCount() > 0) {
        // Insert notification
        $message = "Your {$data['document_type']} request has been " . strtoupper($status) . ".";

        $notif = $pdo->prepare("
            INSERT INTO notifications (user_id, message)
            VALUES (:user_id, :message)
        ");
        $notif->execute([
            'user_id' => $data['user_id'],
            'message' => $message
        ]);

        echo json_encode(['success' => true]);
    }

} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode([
        'error' => 'Database error',
        'debug' => $e->getMessage()
    ]);
}
