<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

include '../includes/db.php';

// Check request method
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(["success" => false, "message" => "Invalid request method"]);
    exit;
}

// Read JSON body
$data = json_decode(file_get_contents('php://input'), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "No JSON data received"]);
    exit;
}

// Extract fields
$user_id = $data['user_id'] ?? null;
$lesson_id = $data['lesson_id'] ?? null;
$score = $data['score'] ?? null;
$total_questions = $data['total_questions'] ?? null;

// Validate input
if (!$user_id || !$lesson_id || $score === null || !$total_questions) {
    echo json_encode(["success" => false, "message" => "Missing required fields", "data" => $data]);
    exit;
}

try {
    $stmt = $conn->prepare("INSERT INTO quiz_results (student_id, lesson_id, score, total_questions) VALUES (?, ?, ?, ?)");
    $success = $stmt->execute([$user_id, $lesson_id, $score, $total_questions]);

    if ($success) {
        echo json_encode(["success" => true, "message" => "Quiz result saved successfully"]);
    } else {
        echo json_encode(["success" => false, "message" => "Failed to save quiz"]);
    }
} catch (PDOException $e) {
    echo json_encode(["success" => false, "message" => "Database error", "error" => $e->getMessage()]);
}
