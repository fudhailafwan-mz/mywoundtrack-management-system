<?php
session_start();
include '../connect.php';

if (!isset($_SESSION['patient_id'])) {
    echo json_encode(["success" => false, "error" => "User not logged in."]);
    exit();
}

$patientId = $_SESSION['patient_id'];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['profile_image'])) {
    $targetDir = "../uploads/";
    $fileName = basename($_FILES["profile_image"]["name"]);
    $targetFilePath = $targetDir . $fileName;
    $imageFileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));

    // Allowed file types
    $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];
    if (!in_array($imageFileType, $allowedTypes)) {
        echo json_encode(["success" => false, "error" => "Invalid file type. Only JPG, PNG, and GIF allowed."]);
        exit();
    }

    // Move the uploaded file to the target directory
    if (move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetFilePath)) {
        // Update the database
        $updateQuery = "UPDATE patient SET image = ? WHERE patient_id = ?";
        $stmt = $conn->prepare($updateQuery);
        $stmt->bind_param("si", $fileName, $patientId);

        if ($stmt->execute()) {
            echo json_encode(["success" => true, "new_image_path" => $targetFilePath]);
        } else {
            echo json_encode(["success" => false, "error" => "Database update failed."]);
        }

        $stmt->close();
    } else {
        echo json_encode(["success" => false, "error" => "File upload failed."]);
    }
} else {
    echo json_encode(["success" => false, "error" => "No file uploaded."]);
}
?>
