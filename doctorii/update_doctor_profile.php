<?php
session_start();
include '../connect.php';

// Check if the request is a POST and if the user is a doctor
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['role']) && $_SESSION['role'] === 'doctor') {
    try {
        // Collect the form data
        $doctorId = $_SESSION['user_id'];
        $fullName = trim($_POST['full-name']);
        $nric = trim($_POST['nric']);
        $address = trim($_POST['home-address']);
        $phone = trim($_POST['phone-number']);
        $newPassword = trim($_POST['account-password']);
        $imageData = null;

        // Validate required fields
        if (empty($fullName) || empty($nric) || empty($address) || empty($phone)) {
            throw new Exception("All fields are required except password and profile image.");
        }

        // Handle image upload
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $allowedTypes = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif'];
            $maxFileSize = 5 * 1024 * 1024; 
            
            // Verify file type
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $_FILES['image']['tmp_name']);
            finfo_close($finfo);
            
            if (!array_key_exists($mimeType, $allowedTypes)) {
                throw new Exception("Invalid file type. Only JPG, PNG, and GIF images are allowed.");
            }
            
            // Verify file size
            if ($_FILES['image']['size'] > $maxFileSize) {
                throw new Exception("File size too large. Maximum size is 5MB.");
            }
            
            // Read the image file
            $imageData = file_get_contents($_FILES['image']['tmp_name']);
            if ($imageData === false) {
                throw new Exception("Failed to read image file.");
            }
        }

        // Start transaction
        $conn->begin_transaction();

        try {
            // First update all non-image fields
            if (!empty($newPassword)) {
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE doctor SET doctor_name = ?, ic = ?, address = ?, phone_number = ?, password_hash = ? WHERE doctor_id = ?");
                $stmt->bind_param("sssssi", $fullName, $nric, $address, $phone, $hashedPassword, $doctorId);
            } else {
                $stmt = $conn->prepare("UPDATE doctor SET doctor_name = ?, ic = ?, address = ?, phone_number = ? WHERE doctor_id = ?");
                $stmt->bind_param("ssssi", $fullName, $nric, $address, $phone, $doctorId);
            }

            if (!$stmt->execute()) {
                throw new Exception("Database error: " . $stmt->error);
            }

            // Then update the image separately if provided
            if ($imageData !== null) {
                $imageStmt = $conn->prepare("UPDATE doctor SET profile_image = ? WHERE doctor_id = ?");
                $imageStmt->bind_param("si", $imageData, $doctorId);
                
                if (!$imageStmt->execute()) {
                    throw new Exception("Failed to update image: " . $imageStmt->error);
                }
            }

            // Commit transaction
            $conn->commit();

            // Success response
            $_SESSION['success_message'] = "Profile updated successfully!";
            header("Location: profile_dr.php");
            exit();

        } catch (Exception $e) {
            // Rollback transaction on error
            $conn->rollback();
            $_SESSION['error_message'] = "Error: " . $e->getMessage();
            header("Location: profile_dr.php");
            exit();
        }
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
        header("Location: profile_dr.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Invalid request";
    header("Location: profile_dr.php");
    exit();
}
?>