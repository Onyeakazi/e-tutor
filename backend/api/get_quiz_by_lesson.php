<?php
header('Content-Type: application/json');
include '../includes/db.php';

$response = ['success' => false, 'message' => 'No quiz found', 'questions' => []];

// Validate lesson_id
if (!isset($_GET['lesson_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing lesson_id parameter']);
    exit;
}

$lesson_id = intval($_GET['lesson_id']);

// Fetch quizzes for this lesson
$sql = "SELECT * FROM quizzes WHERE lesson_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $lesson_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $questions = [];

    while ($row = $result->fetch_assoc()) {
        // Decode JSON if stored as text
        $options = json_decode($row['options'], true);
        if (!is_array($options)) {
            // Fallback if options are stored as comma-separated text
            $options = explode(',', $row['options']);
        }

        $questions[] = [
            'id' => $row['id'],
            'lesson_id' => $row['lesson_id'],
            'question_text' => $row['question_text'],
            'options' => $options,
            'correct_answer' => $row['correct_answer'],
            'media_url' => $row['media_url']
        ];
    }

    $response = [
        'success' => true,
        'message' => 'Quizzes loaded successfully',
        'questions' => $questions
    ];
} else {
    $response = ['success' => false, 'message' => 'No quizzes found for this lesson'];
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>
