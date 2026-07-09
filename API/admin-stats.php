<?php
// api/admin-stats.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM users");
    $users = $stmt->fetch()['count'];

    $stmt = $pdo->query("SELECT COUNT(*) as count FROM courses");
    $courses = $stmt->fetch()['count'];

    $stmt = $pdo->query("SELECT COUNT(*) as count, SUM(amount) as total FROM purchases WHERE status = 'success'");
    $purchasesData = $stmt->fetch();
    $purchases = $purchasesData['count'];
    $revenue = $purchasesData['total'] ?? 0;

    echo json_encode([
        'success' => true,
        'users' => $users,
        'courses' => $courses,
        'purchases' => $purchases,
        'revenue' => $revenue
    ]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>