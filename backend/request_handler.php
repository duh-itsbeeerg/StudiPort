<?php
session_start();
require_once __DIR__ . '/db.php';

// Ensure only logged-in students can submit
if (!isset($_SESSION['user_id']) || ( $_SESSION['role'] ?? '' ) !== 'student') {
    // from backend -> go to frontend login
    redirect('../frontend/login.php');
}

// Only allow POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    // from backend -> go back to frontend dashboard with error
    redirect('../frontend/student_dashboard.php', ['error' => 'invalid_method']);
}

// Get form data
$document_type = trim($_POST['document_type'] ?? '');
$reason        = trim($_POST['reason'] ?? '');
$reason        = $reason !== '' ? $reason : null;

// Validate document type
if ($document_type === '') {
    redirect('../frontend/student_dashboard.php', ['error' => 'missing_type']);
}

try {
    // Insert new request
    $stmt = $pdo->prepare("
        INSERT INTO requests (user_id, document_type, reason, status, created_at, updated_at)
        VALUES (:uid, :document_type, :reason, 'pending', NOW(), NOW())
    ");

    $stmt->execute([
        'uid'           => $_SESSION['user_id'],
        'document_type' => $document_type,
        'reason'        => $reason,
    ]);

    // Success → back to dashboard
    redirect('../frontend/student_dashboard.php', ['success' => 'request_submitted']);

} catch (PDOException $e) {
    // Optional: log $e->getMessage()
    redirect('../frontend/student_dashboard.php', ['error' => 'db_error']);
}