<?php
header("Content-Type: application/json");
include '../includes/db.php';

// ✅ Expect student_id from POST (sent from frontend/localStorage)
$student_id = isset($_POST['student_id']) ? intval($_POST['student_id']) : 0;
$lesson_id = isset($_POST['lesson_id']) ? intval($_POST['lesson_id']) : 0;

if ($student_id <= 0) {
  echo json_encode(["success" => false, "message" => "Missing or invalid student ID."]);
  exit;
}

if ($lesson_id <= 0) {
  echo json_encode(["success" => false, "message" => "Missing or invalid lesson ID."]);
  exit;
}

// ✅ Fetch all quizzes for this lesson
$query = $conn->prepare("SELECT id, correct_answer FROM quizzes WHERE lesson_id = ?");
$query->bind_param("i", $lesson_id);
$query->execute();
$result = $query->get_result();

$total = 0;
$correct = 0;

while ($row = $result->fetch_assoc()) {
  $total++;
  $qid = $row['id'];
  $correct_answer = trim(strtolower($row['correct_answer']));

  // Get student's submitted answer
  $student_answer = isset($_POST["question_$qid"]) ? trim(strtolower($_POST["question_$qid"])) : '';

  if ($student_answer === $correct_answer) {
    $correct++;
  }
}

// ✅ Calculate score safely
$score = ($total > 0) ? round(($correct / $total) * 100) : 0;

// ✅ Save result in database
$stmt = $conn->prepare("INSERT INTO quiz_results (student_id, lesson_id, score, created_at) VALUES (?, ?, ?, NOW())");
$stmt->bind_param("iii", $student_id, $lesson_id, $score);

if ($stmt->execute()) {
  echo json_encode([
    "success" => true,
    "message" => "Quiz submitted successfully! You scored $score%.",
    "score" => $score
  ]);
} else {
  echo json_encode([
    "success" => false,
    "message" => "Failed to save quiz result. Please try again."
  ]);
}

// ✅ Clean up
$stmt->close();
$query->close();
$conn->close();
?>
