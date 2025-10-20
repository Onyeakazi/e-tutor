<?php
header('Content-Type: application/json');
include '../includes/db.php';

$response = ['success' => false, 'message' => 'Unknown error'];

// Check required fields
if (!isset($_POST['id'], $_POST['title'], $_POST['subject'], $_POST['content_type'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

$id = intval($_POST['id']);
$title = $_POST['title'];
$subject = $_POST['subject'];
$content_type = $_POST['content_type'];

// Fetch current media (so we can keep it if no new file uploaded)
$sql = "SELECT content_url FROM lessons WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$current = $result->fetch_assoc();
$currentMedia = $current ? $current['content_url'] : null;
$stmt->close();

// Handle file upload if new file is provided
$media_url = $currentMedia;
if (isset($_FILES['media']) && $_FILES['media']['error'] == 0) {
    $uploadDir = '../uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    $filename = time() . '_' . basename($_FILES['media']['name']);
    $targetPath = $uploadDir . $filename;

    // Check allowed file types (you can expand this list)
    $allowed = ['mp4', 'avi', 'mov', 'pdf', 'jpg', 'png', 'jpeg'];
    $fileExt = strtolower(pathinfo($filename, PATHINFO_EXTENSION));

    if (in_array($fileExt, $allowed)) {
        if (move_uploaded_file($_FILES['media']['tmp_name'], $targetPath)) {
            $media_url = 'uploads/' . $filename;
        } else {
            echo json_encode(['success' => false, 'message' => 'File upload failed.']);
            exit;
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid file type.']);
        exit;
    }
}

// Update the lesson
$sql = "UPDATE lessons SET title=?, subject=?, content_type=?, content_url=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssssi", $title, $subject, $content_type, $media_url, $id);

if ($stmt->execute()) {
    $response = ['success' => true, 'message' => 'Lesson updated successfully!'];
} else {
    $response = ['success' => false, 'message' => 'Failed to update lesson.'];
}

$stmt->close();
$conn->close();

echo json_encode($response);
?>
