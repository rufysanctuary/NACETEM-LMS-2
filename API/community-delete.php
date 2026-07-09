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
$userId = $_SESSION['user_id'];
$role = $_SESSION['user_role'] ?? '';

try {
    // Check ownership or admin
    $stmt = $pdo->prepare("SELECT user_id FROM community_posts WHERE id = ?");
    $stmt->execute([$postId]);
    $post = $stmt->fetch();
    if (!$post || ($post['user_id'] != $userId && $role !== 'admin')) {
        echo json_encode(['success' => false, 'message' => 'Unauthorized']);
        exit;
    }
    $stmt = $pdo->prepare("DELETE FROM community_posts WHERE id = ?");
    $stmt->execute([$postId]);
    echo json_encode(['success' => true, 'message' => 'Post deleted']);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>