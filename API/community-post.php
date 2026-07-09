<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}
require_once '../config/database.php';

$data = json_decode(file_get_contents('php://input'), true);
$content = $data['content'] ?? '';
$type = $data['type'] ?? 'post';
$userId = $_SESSION['user_id'];

if (empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Content required']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO community_posts (user_id, content, type) VALUES (?, ?, ?)");
    $stmt->execute([$userId, $content, $type]);
    echo json_encode(['success' => true, 'message' => 'Post created']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>