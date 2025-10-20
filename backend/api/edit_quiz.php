<?php
header('Content-Type: application/json');
include '../includes/db.php';

// Default response
$response = ['success' => false, 'message' => 'Unknown error'];

// ✅ Validate required POST data
if (
    !isset($_POST['id']) ||
    !isset($_POST['question_text']) ||
    !isset($_POST['options']) ||
    !isset($_POST['correct_answer'])
) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$id = intval($_POST['id']);
$question_text = trim($_POST['question_text']);
$options_raw = trim($_POST['options']);
$correct_answer = trim($_POST['correct_answer']);

// ✅ Convert options (comma-separated or JSON)
if (strpos($options_raw, '[') === 0) {
    // Already JSON
    $options = $options_raw;
} else {
    // Convert comma-separated to JSON
    $options_array = array_map('trim', explode(',', $options_raw));
    $options = json_encode($options_array, JSON_UNESCAPED_UNICODE);
}

// ✅ Get current quiz info
$sql = "SELECT media_url FROM quizzes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$current = $result->fetch_assoc();
$currentMedia = $current ? $current['media_url'] : null;
$stmt->close();

// ✅ Handle media upload (optional)
$media_url = $currentMedia;
if (isset($_FILES['media']) && $_FILES['media']['error'] === 0) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);

    $filename = time() . '_' . basename($_FILES['media']['name']);
    $targetPath = $uploadDir . $filename;

    $allowed = ['mp4', 'avi', 'mov', 'jpg', 'png', 'pdf'];
    $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (in_array($fileExt, $allowed)) {
        if (move_uploaded_file($_FILES['media']['tmp_name'], $targetPath)) {
            $media_url = 'uploads/' . $filename;
        } else {
            echo json_encode(['success' => false, 'message' => 'File upload failed']);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid file type']);
        exit;
    }
}

// ✅ Update quiz record
$sql = "UPDATE quizzes SET question_text=?, options=?, correct_answer=?, media_url=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $question_text, $options, $correct_answer, $media_url, $id);

if ($stmt->execute()) {
    $response = ['success' => true, 'message' => 'Quiz updated successfully!'];
} else {
    $response = ['success' => false, 'message' => 'Database update failed: ' . $stmt->error];
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>
