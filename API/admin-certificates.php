<?php
// api/admin-certificates.php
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
        SELECT c.*, u.name as user_name
        FROM certificates c
        LEFT JOIN users u ON c.user_id = u.id
        ORDER BY c.issued_at DESC
        LIMIT 100
    ");
    $certificates = $stmt->fetchAll();
    echo json_encode(['success' => true, 'certificates' => $certificates]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>