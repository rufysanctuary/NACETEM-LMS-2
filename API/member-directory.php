<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
session_start();

require_once '../config/database.php';

$search = isset($_GET['search']) ? '%' . $_GET['search'] . '%' : '%';

try {
    $stmt = $pdo->prepare("
        SELECT id, name, email, occupation, institution, skills, country, photo, bio, role
        FROM users
        WHERE status = 'active' AND (
            name LIKE :search OR
            occupation LIKE :search OR
            skills LIKE :search OR
            country LIKE :search
        )
        ORDER BY name
    ");
    $stmt->execute(['search' => $search]);
    $members = $stmt->fetchAll();

    foreach ($members as &$member) {
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM purchases WHERE user_id = ? AND status = 'success'");
        $stmt->execute([$member['id']]);
        $member['courses_enrolled'] = $stmt->fetch()['count'];
        $member['initials'] = strtoupper(substr($member['name'], 0, 2));
    }

    echo json_encode(['success' => true, 'members' => $members]);
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
?>