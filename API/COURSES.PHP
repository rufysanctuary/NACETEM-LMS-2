<?php
// api/courses.php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Enable error reporting for debugging (remove in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

require_once '../config/database.php';

try {
    // Get all courses from database
    $stmt = $pdo->query("SELECT * FROM courses ORDER BY id");
    $courses = $stmt->fetchAll();

    // Add video data for Nanotechnology (course_id = 1)
    $courses = array_map(function($course) {
        if ($course['id'] == 1) {
            $course['videos'] = [
                ['id' => 101, 'title' => 'Module 1: Introduction to Nanotechnology', 'duration' => '45:30'],
                ['id' => 102, 'title' => 'Module 2: Nanomaterials and Properties', 'duration' => '52:15']
            ];
        } else {
            $course['videos'] = [];
        }
        return $course;
    }, $courses);

    // Return success response
    echo json_encode([
        'success' => true,
        'data' => $courses
    ]);

} catch(PDOException $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch(Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?>