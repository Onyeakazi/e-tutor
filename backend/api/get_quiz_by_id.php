<?php
header('Content-Type: application/json');
include '../includes/db.php';

// Check if quiz ID is provided
if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Quiz ID not provided.']);
    exit;
}

$id = intval($_GET['id']);

// ✅ Adjusted column names to match your database
$sql = "SELECT id, lesson_id, question_text, options, correct_answer, media_url FROM quizzes WHERE id = ?";
$stmt = $conn->prepare($sql);

if (!$stmt) {
    echo json_encode(['success' => false, 'message' => 'Database prepare failed: ' . $conn->error]);
    exit;
}

$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result && $result->num_rows > 0) {
    $quiz = $result->fetch_assoc();

    // Decode JSON options (if stored as JSON in DB)
    if (!empty($quiz['options'])) {
        $decoded = json_decode($quiz['options'], true);
        if (json_last_error() === JSON_ERROR_NONE) {
            $quiz['options'] = $decoded;
        }
    }

    echo json_encode(['success' => true, 'quiz' => $quiz]);
} else {
    echo json_encode(['success' => false, 'message' => 'Quiz not found.']);
}

$stmt->close();
$conn->close();
?>
