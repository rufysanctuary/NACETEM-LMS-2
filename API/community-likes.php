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

try {
    // Check if already liked
    $stmt = $pdo->prepare("SELECT id FROM community_likes WHERE post_id = ? AND user_id = ?");
    $stmt->execute([$postId, $userId]);
    if ($stmt->fetch()) {
        // Unlike
        $stmt = $pdo->prepare("DELETE FROM community_likes WHERE post_id = ? AND user_id = ?");
        $stmt->execute([$postId, $userId]);
        echo json_encode(['success' => true, 'action' => 'unliked']);
    } else {
        $stmt = $pdo->prepare("INSERT INTO community_likes (post_id, user_id) VALUES (?, ?)");
        $stmt->execute([$postId, $userId]);
        echo json_encode(['success' => true, 'action' => 'liked']);
    }
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>