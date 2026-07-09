<?php
// api/admin-users.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['user_role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized']);
    exit;
}

require_once '../config/database.php';

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT id, name, email, role, status, created_at FROM users ORDER BY id");
    $users = $stmt->fetchAll();
    echo json_encode(['success' => true, 'users' => $users]);
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    if ($action === 'toggle_status') {
        $userId = $data['user_id'];
        $status = $data['status'];
        $stmt = $pdo->prepare("UPDATE users SET status = ? WHERE id = ?");
        $stmt->execute([$status, $userId]);
        echo json_encode(['success' => true, 'message' => 'Status updated']);
    } elseif ($action === 'delete') {
        $userId = $data['user_id'];
        $stmt = $pdo->prepare("DELETE FROM users WHERE id = ?");
        $stmt->execute([$userId]);
        echo json_encode(['success' => true, 'message' => 'User deleted']);
    }
}
?>