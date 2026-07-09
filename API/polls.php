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

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    if ($action === 'create') {
        $question = $data['question'];
        $options = $data['options']; // array
        $expires = $data['expires'] ?? null;

        $stmt = $pdo->prepare("INSERT INTO polls (question, options, created_by, expires_at) VALUES (?, ?, ?, ?)");
        $stmt->execute([$question, json_encode($options), $userId, $expires]);
        echo json_encode(['success' => true, 'message' => 'Poll created']);
    } elseif ($action === 'vote') {
        $pollId = $data['poll_id'];
        $optionIndex = $data['option_index'];

        // Check if already voted
        $stmt = $pdo->prepare("SELECT id FROM poll_votes WHERE poll_id = ? AND user_id = ?");
        $stmt->execute([$pollId, $userId]);
        if ($stmt->fetch()) {
            echo json_encode(['success' => false, 'message' => 'Already voted']);
            exit;
        }

        $stmt = $pdo->prepare("INSERT INTO poll_votes (poll_id, user_id, option_index) VALUES (?, ?, ?)");
        $stmt->execute([$pollId, $userId, $optionIndex]);
        echo json_encode(['success' => true, 'message' => 'Vote recorded']);
    }
} elseif ($method === 'GET') {
    $stmt = $pdo->query("
        SELECT p.*, u.name as creator_name
        FROM polls p
        JOIN users u ON p.created_by = u.id
        WHERE p.is_active = 1 AND (p.expires_at IS NULL OR p.expires_at > NOW())
        ORDER BY p.created_at DESC
    ");
    $polls = $stmt->fetchAll();

    foreach ($polls as &$poll) {
        $poll['options'] = json_decode($poll['options'], true);
        // Get vote counts
        $stmt = $pdo->prepare("SELECT option_index, COUNT(*) as count FROM poll_votes WHERE poll_id = ? GROUP BY option_index");
        $stmt->execute([$poll['id']]);
        $counts = [];
        while ($row = $stmt->fetch()) {
            $counts[$row['option_index']] = $row['count'];
        }
        $poll['votes'] = $counts;
        // Check if user voted
        $stmt = $pdo->prepare("SELECT option_index FROM poll_votes WHERE poll_id = ? AND user_id = ?");
        $stmt->execute([$poll['id'], $userId]);
        $poll['user_vote'] = $stmt->fetchColumn() ?: null;
    }
    echo json_encode(['success' => true, 'polls' => $polls]);
}
?>