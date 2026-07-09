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
        $title = $data['title'];
        $description = $data['description'];
        $location = $data['location'] ?? '';
        $start = $data['start_time'];
        $end = $data['end_time'] ?? null;
        $type = $data['event_type'] ?? 'other';
        $isVirtual = $data['is_virtual'] ?? 0;
        $link = $data['meeting_link'] ?? '';
        $max = $data['max_attendees'] ?? null;

        $stmt = $pdo->prepare("INSERT INTO events (title, description, location, start_time, end_time, event_type, created_by, is_virtual, meeting_link, max_attendees) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $location, $start, $end, $type, $userId, $isVirtual, $link, $max]);
        echo json_encode(['success' => true, 'message' => 'Event created']);
    } elseif ($action === 'rsvp') {
        $eventId = $data['event_id'];
        $status = $data['status'] ?? 'going';
        $stmt = $pdo->prepare("INSERT INTO event_rsvps (event_id, user_id, status) VALUES (?, ?, ?) ON DUPLICATE KEY UPDATE status = ?");
        $stmt->execute([$eventId, $userId, $status, $status]);
        echo json_encode(['success' => true, 'message' => 'RSVP updated']);
    }
} elseif ($method === 'GET') {
    $stmt = $pdo->query("
        SELECT e.*, u.name as organizer_name,
        (SELECT COUNT(*) FROM event_rsvps WHERE event_id = e.id) as attendee_count
        FROM events e
        JOIN users u ON e.created_by = u.id
        WHERE e.start_time >= NOW()
        ORDER BY e.start_time ASC
    ");
    $events = $stmt->fetchAll();

    foreach ($events as &$event) {
        $stmt = $pdo->prepare("SELECT status FROM event_rsvps WHERE event_id = ? AND user_id = ?");
        $stmt->execute([$event['id'], $userId]);
        $event['user_status'] = $stmt->fetchColumn() ?: null;
    }
    echo json_encode(['success' => true, 'events' => $events]);
}
?>