<?php
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_GET['id'])) {
  echo json_encode(['success' => false, 'message' => 'User ID missing.']);
  exit;
}

$id = intval($_GET['id']);
$sql = "DELETE FROM users WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to delete user.']);
}

$stmt->close();
$conn->close();
?>
