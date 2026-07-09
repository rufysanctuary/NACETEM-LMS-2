<?php
// api/admin-payments.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/database.php';

try {
    $stmt = $pdo->query("
        SELECT p.*, u.name as user_name, c.title as course_title
        FROM purchases p
        LEFT JOIN users u ON p.user_id = u.id
        LEFT JOIN courses c ON p.course_id = c.id
        ORDER BY p.purchase_date DESC
        LIMIT 100
    ");
    $payments = $stmt->fetchAll();
    echo json_encode(['success' => true, 'payments' => $payments]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>