<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}
require_once '../config/database.php';
$userId = $_SESSION['user_id'];

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    $stmt = $pdo->query("SELECT g.*, (SELECT COUNT(*) FROM group_members WHERE group_id = g.id) as member_count, 
        EXISTS(SELECT 1 FROM group_members WHERE group_id = g.id AND user_id = $userId) as is_member
        FROM `groups` g ORDER BY g.name");
    $groups = $stmt->fetchAll();
    echo json_encode(['success' => true, 'groups' => $groups]);
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    if ($action === 'create') {
        $name = $data['name'];
        $desc = $data['description'] ?? '';
        $cat = $data['category'] ?? '';
        $stmt = $pdo->prepare("INSERT INTO `groups` (name, description, category, created_by) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $desc, $cat, $userId]);
        // Auto-join creator
        $groupId = $pdo->lastInsertId();
        $stmt = $pdo->prepare("INSERT INTO group_members (group_id, user_id, role) VALUES (?, ?, 'admin')");
        $stmt->execute([$groupId, $userId]);
        echo json_encode(['success' => true, 'message' => 'Group created']);
    } elseif ($action === 'join') {
        $groupId = $data['group_id'];
        $stmt = $pdo->prepare("INSERT IGNORE INTO group_members (group_id, user_id) VALUES (?, ?)");
        $stmt->execute([$groupId, $userId]);
        echo json_encode(['success' => true, 'message' => 'Joined group']);
    }
}
?>