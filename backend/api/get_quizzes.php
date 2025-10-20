<?php
header('Content-Type: application/json');
include '../includes/db.php';

$sql = "SELECT q.id, q.lesson_id, q.question_text, q.correct_answer, q.created_at, l.title AS lesson_title 
        FROM quizzes q 
        LEFT JOIN lessons l ON q.lesson_id = l.id 
        ORDER BY q.created_at DESC";

$result = $conn->query($sql);
$quizzes = [];

while($row = $result->fetch_assoc()) {
    $quizzes[] = $row;
}

echo json_encode($quizzes);
?>
