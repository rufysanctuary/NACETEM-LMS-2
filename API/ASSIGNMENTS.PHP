<?php
// api/assignments.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');

require_once '../config/database.php';

try {
    $stmt = $pdo->query("SELECT * FROM assignments ORDER BY due_date ASC");
    $assignments = $stmt->fetchAll();
    
    echo json_encode(['success' => true, 'data' => $assignments]);
    
} catch(PDOException $e) {
    echo json_encode(['success' => false, 'message' => 'Database error']);
}
?>