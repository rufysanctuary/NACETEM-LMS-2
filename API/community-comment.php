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
$postId = $data['post_id'] ?? 0;
$content = $data['content'] ?? '';
$userId = $_SESSION['user_id'];

if (empty($content)) {
    echo json_encode(['success' => false, 'message' => 'Comment empty']);
    exit;
}

try {
    $stmt = $pdo->prepare("INSERT INTO community_comments (post_id, user_id, content) VALUES (?, ?, ?)");
    $stmt->execute([$postId, $userId, $content]);
    echo json_encode(['success' => true, 'message' => 'Comment added']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>