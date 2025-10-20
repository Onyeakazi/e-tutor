<?php
session_start();
header('Content-Type: application/json');
include '../includes/db.php';

// Ensure only admin can add
// if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin'){
//     echo json_encode(['success'=>false, 'message'=>'Unauthorized']);
//     exit;
// }

// Validate input
$title = $_POST['title'] ?? '';
$subject = $_POST['subject'] ?? '';
$content_type = $_POST['content_type'] ?? '';

if(empty($title) || empty($subject) || empty($content_type)){
    echo json_encode(['success'=>false, 'message'=>'All fields are required']);
    exit;
}

// Handle file upload (optional)
$content_url = '';
if(isset($_FILES['content_file'])){
    $target_dir = "../upload/";
    $filename = time() . '_' . basename($_FILES["content_file"]["name"]);
    $target_file = $target_dir . $filename;

    if(move_uploaded_file($_FILES["content_file"]["tmp_name"], $target_file)){
        $content_url = "upload/" . $filename;
    }
}

// Insert into database
$sql = "INSERT INTO lessons (title, subject, content_type, content_url) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ssss", $title, $subject, $content_type, $content_url);

if($stmt->execute()){
    echo json_encode(['success'=>true, 'message'=>'Lesson added successfully']);
}else{
    echo json_encode(['success'=>false, 'message'=>$conn->error]);
}
?>
