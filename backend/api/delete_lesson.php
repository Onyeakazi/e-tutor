<?php
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo json_encode(['success' => false, 'message' => 'Lesson ID required']);
    exit;
}

$id = intval($_GET['id']);

$sql = "DELETE FROM lessons WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);

if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'Lesson deleted successfully']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete lesson']);
}

$stmt->close();
$conn->close();
?>
