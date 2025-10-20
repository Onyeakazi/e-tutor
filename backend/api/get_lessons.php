<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
header('Content-Type: application/json');

include '../includes/db.php';

$subject = isset($_GET['subject']) ? strtolower(trim($_GET['subject'])) : '';

// $lessons = [];

if ($subject !== '') {
    // Use LIKE to allow partial, case-insensitive match
    $stmt = $conn->prepare("SELECT * FROM lessons WHERE LOWER(subject) LIKE ?");
    if ($stmt) {
        $like = '%' . $subject . '%'; // allows flexible match e.g. "english" matches "English Language"
        $stmt->bind_param('s', $like);
        $stmt->execute();

        $result = $stmt->get_result();
        $lessons = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];

        $stmt->close();
    } else {
        echo json_encode(["success" => false, "message" => "Database prepare failed: " . $conn->error]);
        exit;
    }
} else {
    // Fetch all lessons if subject not specified
    $result = $conn->query("SELECT * FROM lessons");
    if ($result) {
        $lessons = $result->fetch_all(MYSQLI_ASSOC);
    }
}

// Always return JSON
echo json_encode(["success" => true, "lessons" => $lessons]);
?>
