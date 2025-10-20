<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

// Validate input
$lesson_id = $_POST['lesson_id'] ?? '';
$question_text = $_POST['question'] ?? '';
$option1 = $_POST['option1'] ?? '';
$option2 = $_POST['option2'] ?? '';
$option3 = $_POST['option3'] ?? '';
$option4 = $_POST['option4'] ?? '';
$correct_answer = $_POST['correct_option'] ?? '';

if (empty($lesson_id) || empty($question_text) || empty($option1) || empty($option2) || empty($option3) || empty($option4) || empty($correct_answer)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit;
}

// Store all options as JSON
$options = json_encode([$option1, $option2, $option3, $option4]);

$sql = "INSERT INTO quizzes (lesson_id, question_text, options, correct_answer) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("isss", $lesson_id, $question_text, $options, $correct_answer);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Quiz added successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $stmt->error]);
}
?>
