<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

require_once '../config/database.php';

$type = isset($_GET['type']) ? $_GET['type'] : 'home';
$userId = $_SESSION['user_id'] ?? 0;

try {
    $query = "
        SELECT p.*, u.name as author_name,
        (SELECT COUNT(*) FROM community_likes WHERE post_id = p.id) as likes_count,
        (SELECT COUNT(*) FROM community_comments WHERE post_id = p.id) as comments_count,
        EXISTS(SELECT 1 FROM community_likes WHERE post_id = p.id AND user_id = ?) as is_liked
        FROM community_posts p
        JOIN users u ON p.user_id = u.id
        WHERE p.type = 'post'
        ORDER BY p.created_at DESC
    ";
    $stmt = $pdo->prepare($query);
    $stmt->execute([$userId]);
    $posts = $stmt->fetchAll();

    // Get comments for each post
    foreach ($posts as &$post) {
        $stmt = $pdo->prepare("SELECT c.*, u.name as author_name FROM community_comments c JOIN users u ON c.user_id = u.id WHERE c.post_id = ? ORDER BY c.created_at ASC");
        $stmt->execute([$post['id']]);
        $post['comments'] = $stmt->fetchAll();
    }

    echo json_encode(['success' => true, 'posts' => $posts]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>