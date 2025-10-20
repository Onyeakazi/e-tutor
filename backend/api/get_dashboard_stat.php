<?php
header('Content-Type: application/json');
include '../includes/db.php';

$response = [
    'lessons' => 0,
    'quizzes' => 0,
    'users' => 0,
    'recent' => []
];

// Fetch total lessons
$lessonResult = $conn->query("SELECT COUNT(*) AS total FROM lessons");
if ($lessonResult) {
    $response['lessons'] = $lessonResult->fetch_assoc()['total'];
}

// Fetch total quizzes
$quizResult = $conn->query("SELECT COUNT(*) AS total FROM quizzes");
if ($quizResult) {
    $response['quizzes'] = $quizResult->fetch_assoc()['total'];
}

// Fetch total users
$userResult = $conn->query("SELECT COUNT(*) AS total FROM users");
if ($userResult) {
    $response['users'] = $userResult->fetch_assoc()['total'];
}

// Fetch recent activity (optional - dummy for now)
$response['recent'] = [
    ['user' => 'Jane Doe', 'action' => 'Completed Quiz 1', 'date' => '2025-10-15'],
    ['user' => 'John Smith', 'action' => 'Added Lesson: Numbers', 'date' => '2025-10-14'],
    ['user' => 'Alice Brown', 'action' => 'Updated Quiz: Alphabet', 'date' => '2025-10-14']
];

echo json_encode($response);
?>
