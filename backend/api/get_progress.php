<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_GET['user_id'])) {
    echo json_encode(['success' => false, 'message' => 'User ID not provided']);
    exit;
}

$user_id = $_GET['user_id'];

try {
    $stmt = $conn->prepare("
        SELECT 
            l.title AS lesson_title, 
            q.score, 
            q.total_questions,
            q.created_at AS date_taken,
            CASE 
                WHEN q.score >= 50 THEN 'Completed'
                ELSE 'In Progress'
            END AS status
        FROM lessons l
        LEFT JOIN quiz_results q 
            ON l.id = q.lesson_id 
            AND q.student_id = ?
        ORDER BY l.id ASC
    ");

    if ($stmt === false) {
        throw new Exception('Prepare failed: ' . $conn->error);
    }

    $stmt->bind_param('i', $user_id);

    if (!$stmt->execute()) {
        throw new Exception('Execute failed: ' . $stmt->error);
    }

    $result = $stmt->get_result();
    $progress = [];

    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $progress[] = [
                'lesson_title' => $row['lesson_title'],
                'score' => $row['score'] ?? 0,
                'total_questions' => $row['total_questions'] ?? 0,
                'date_taken' => $row['date_taken'] ?? null,
                'status' => $row['status']
            ];
        }
    }

    echo json_encode(['success' => true, 'progress' => $progress]);
} catch (Exception $e) {
    echo json_encode(['success' => false, 'message' => 'Database error: ' . $e->getMessage()]);
}
?>
