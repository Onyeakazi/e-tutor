<?php
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_GET['id'])) {
  echo json_encode(['success' => false, 'message' => 'User ID missing.']);
  exit;
}

$id = intval($_GET['id']);
$defaultPassword = password_hash('123456', PASSWORD_DEFAULT);

$sql = "UPDATE users SET password=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("si", $defaultPassword, $id);

if ($stmt->execute()) {
  echo json_encode(['success' => true, 'message' => 'Password reset to default (123456).']);
} else {
  echo json_encode(['success' => false, 'message' => 'Failed to reset password.']);
}

$stmt->close();
$conn->close();
?>
