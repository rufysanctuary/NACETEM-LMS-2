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
$role = $_SESSION['user_role'];

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    try {
        $stmt = $pdo->prepare("
            SELECT a.*, c.title as course_title, u.name as instructor_name,
            EXISTS(SELECT 1 FROM community_submissions WHERE assignment_id = a.id AND user_id = ?) as submitted,
            (SELECT grade FROM community_submissions WHERE assignment_id = a.id AND user_id = ?) as grade
            FROM community_assignments a
            LEFT JOIN courses c ON a.course_id = c.id
            LEFT JOIN users u ON a.created_by = u.id
            WHERE a.due_date >= NOW() OR a.due_date IS NULL
            ORDER BY a.created_at DESC
        ");
        $stmt->execute([$userId, $userId]);
        $assignments = $stmt->fetchAll();
        foreach ($assignments as &$a) {
            $a['status'] = $a['submitted'] ? ($a['grade'] !== null ? 'graded' : 'submitted') : 'pending';
        }
        echo json_encode(['success' => true, 'assignments' => $assignments]);
    } catch(PDOException $e) {
        echo json_encode(['success' => false, 'message' => $e->getMessage()]);
    }
}

if ($method === 'POST') {
    $data = json_decode(file_get_contents('php://input'), true);
    $action = $data['action'] ?? '';

    if ($action === 'create') {
        if ($role !== 'instructor' && $role !== 'admin') {
            echo json_encode(['success' => false, 'message' => 'Only instructors can create assignments']);
            exit;
        }
        $title = $data['title'];
        $desc = $data['description'];
        $courseId = $data['course_id'] ?? null;
        $due = $data['due_date'] ?? null;
        $points = $data['points'] ?? 100;
        $stmt = $pdo->prepare("INSERT INTO community_assignments (course_id, title, description, due_date, points, created_by) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$courseId, $title, $desc, $due, $points, $userId]);
        echo json_encode(['success' => true, 'message' => 'Assignment created']);
    } elseif ($action === 'submit') {
        $assignmentId = $data['assignment_id'];
        $answer = $data['answer'];
        $stmt = $pdo->prepare("INSERT INTO community_submissions (assignment_id, user_id, answer) VALUES (?, ?, ?)");
        $stmt->execute([$assignmentId, $userId, $answer]);
        echo json_encode(['success' => true, 'message' => 'Assignment submitted']);
    }
}
?>