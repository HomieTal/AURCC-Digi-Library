<?php
session_start();

// Include database connection
include 'db.php';

header('Content-Type: application/json'); // Set content type to JSON

$response = [
    "success" => false,
    "message" => "Upload failed. Please try again."
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $department = $_POST['department'];
    $semester = (int) $_POST['semester'];
    $subject_id = (int) $_POST['subject'];
    $file = $_FILES['file'];

    // File upload logic
    $target_dir = "uploads/";
    $file_path = $target_dir . basename($file["name"]);

    if (move_uploaded_file($file["tmp_name"], $file_path)) {
        try {
            // Insert uploaded file info into the database
            $sql = "INSERT INTO materials (subject_id, material_name, file_path, approved) VALUES (:subject_id, :title, :file_path, 0)";
            $stmt = $conn->prepare($sql);
            $stmt->bindParam(':subject_id', $subject_id);
            $stmt->bindParam(':title', $title);
            $stmt->bindParam(':file_path', $file_path);
            $stmt->execute();

            $response["success"] = true;
            $response["message"] = "Material uploaded successfully! Awaiting approval.";
        } catch (PDOException $e) {
            $response["message"] = "Database error: " . $e->getMessage();
        }
    } else {
        $response["message"] = "File upload failed!";
    }
} else {
    $response["message"] = "Invalid request method.";
}

echo json_encode($response);
?>
