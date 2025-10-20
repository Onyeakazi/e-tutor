<?php
header('Content-Type: application/json');
include '../includes/db.php';

$sql = "SELECT id, name, email, role, created_at FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
  $users = [];
  while ($row = $result->fetch_assoc()) {
    $users[] = $row;
  }
  echo json_encode(['success' => true, 'users' => $users]);
} else {
  echo json_encode(['success' => false, 'message' => 'No users found.']);
}

$conn->close();
?>
