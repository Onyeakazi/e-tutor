<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

include '../includes/db.php';

// If you're using sessions
session_start();
$user_id = $_SESSION['user_id'] ?? $_GET['user_id'] ?? null;

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'User not logged in']);
    exit;
}

// Get student name
$nameQuery = $conn->prepare("SELECT name FROM users WHERE id = ?");
$nameQuery->bind_param("i", $user_id);
$nameQuery->execute();
$nameResult = $nameQuery->get_result()->fetch_assoc();
$name = $nameResult ? $nameResult['name'] : 'Student';

// Get total lessons
$lessonQuery = $conn->query("SELECT COUNT(*) AS total FROM lessons");
$total_lessons = $lessonQuery->fetch_assoc()['total'];

// Get total quizzes taken
$quizQuery = $conn->prepare("SELECT COUNT(*) AS total FROM quiz_results WHERE student_id = ?");
$quizQuery->bind_param("i", $user_id);
$quizQuery->execute();
$total_quizzes = $quizQuery->get_result()->fetch_assoc()['total'];

// Get average score
$avgQuery = $conn->prepare("SELECT AVG(score) AS avg_score FROM quiz_results WHERE student_id = ?");

$avgQuery->bind_param("i", $user_id);
$avgQuery->execute();
$avgData = $avgQuery->get_result()->fetch_assoc();
$avg_score = $avgData['avg_score'] ? round($avgData['avg_score'], 1) : 0;

// Final JSON response
echo json_encode([
    'success' => true,
    'name' => $name,
    'total_lessons' => $total_lessons,
    'total_quizzes' => $total_quizzes,
    'avg_score' => $avg_score
]);
?>
