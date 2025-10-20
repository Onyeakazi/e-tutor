<?php
header('Content-Type: application/json');
include '../includes/db.php';

$id = $_GET['id'] ?? '';

if (empty($id)) {
  echo json_encode(['success' => false, 'message' => 'Missing lesson ID']);
  exit;
}

$sql = "SELECT * FROM lessons WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
  echo json_encode(['success' => false, 'message' => 'Lesson not found']);
  exit;
}

$lesson = $result->fetch_assoc();

// Check if quiz exists for this lesson
$q = $conn->prepare("SELECT COUNT(*) as count FROM quizzes WHERE lesson_id = ?");
$q->bind_param("i", $id);
$q->execute();
$quizResult = $q->get_result()->fetch_assoc();

$lesson['has_quiz'] = $quizResult['count'] > 0;

echo json_encode(['success' => true, 'lesson' => $lesson]);
?>
