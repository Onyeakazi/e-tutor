<?php
header('Content-Type: application/json');
include '../includes/db.php';

if (!isset($_GET['id'])) {
    echo json_encode(["error" => "No ID provided"]);
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM lessons WHERE id = $id";
$result = $conn->query($sql);

if ($result && $result->num_rows > 0) {
    echo json_encode($result->fetch_assoc());
} else {
    echo json_encode(["error" => "Lesson not found"]);
}
?>


