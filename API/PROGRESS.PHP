<?php
// api/progress.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';
session_start();

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not logged in']);
    exit;
}

$user_id = $_SESSION['user_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    
    $course_id = $data['course_id'] ?? null;
    $video_id = $data['video_id'] ?? null;
    $progress = $data['progress'] ?? 0;
    
    if (!$course_id || !$video_id) {
        echo json_encode(['success' => false, 'message' => 'Missing data']);
        exit;
    }
    
    $completed = $progress >= 90 ? 1 : 0;
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO progress (user_id, course_id, video_id, progress_percent, completed) 
            VALUES (?, ?, ?, ?, ?) 
            ON DUPLICATE KEY UPDATE progress_percent = ?, completed = ?
        ");
        $stmt->execute([$user_id, $course_id, $video_id, $progress, $completed, $progress, $completed]);
        
        echo json_encode(['success' => true, 'message' => 'Progress saved']);
        
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => 'Database error']);
    }
}
?>