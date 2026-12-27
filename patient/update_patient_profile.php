<?php
session_start();
include '../connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION['role'] === 'patient') {
    $patientId = $_SESSION['user_id'];
    $fullName = $_POST['full-name'];
    $nric = $_POST['nric'];
    $address = $_POST['home-address'];
    $phone = $_POST['phone-number'];
    $newPassword = $_POST['account-password'];
    $occupation = $_POST['occupation'];
    $race = $_POST['race'];

    // Handle password update only if new password provided
    $passwordUpdate = '';
    if (!empty($newPassword) && $newPassword !== "••••••••") {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $passwordUpdate = ", password_hash = ?";
    }

    // Handle image upload
    $imageUpdate = '';
    $imageData = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $imageTmp = $_FILES['profile_image']['tmp_name'];
        $imageData = file_get_contents($imageTmp);
        $imageUpdate = ", profile_image = ?";
    }

    try {
        $sql = "UPDATE patient SET 
                patient_name = ?, 
                ic = ?, 
                address = ?, 
                phone_number = ?,
                occupation = ?,
                race = ?";
        
        $types = "ssssss";
        $params = [$fullName, $nric, $address, $phone, $occupation, $race];
    
        if (!empty($passwordUpdate)) {
            $sql .= $passwordUpdate;
            $types .= "s";
            $params[] = $hashedPassword;
        }
    
        if (!empty($imageUpdate)) {
            $sql .= $imageUpdate;
            $types .= "b";
            $params[] = $imageData;
        }
    
        $sql .= " WHERE patient_id = ?";
        $types .= "i";
        $params[] = $patientId;
    
        $stmt = $conn->prepare($sql);
    
        // Bind parameters properly
        $paramTypes = $types;
        $paramValues = $params;
        
        // Create an array of references for bind_param
        $bindParams = array($paramTypes);
        for ($i = 0; $i < count($paramValues); $i++) {
            $bindParams[] = &$paramValues[$i];
        }
        
        // Bind parameters
        call_user_func_array(array($stmt, 'bind_param'), $bindParams);
    
        // Send image data if applicable
        if (!empty($imageUpdate)) {
            $index = strpos($types, 'b');
            if ($index !== false) {
                $stmt->send_long_data($index, $imageData);
            }
        }
    
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Profile updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating profile: " . $stmt->error;
        }
    
        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }

    header("Location: profile_patient.php");
    exit();
}
?>