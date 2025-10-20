<?php
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing quiz ID']);
    exit;
}

$id = intval($_GET['id']);
$sql = "DELETE FROM quizzes WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Quiz deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete quiz']);
}

$stmt->close();
$conn->close();
?>
