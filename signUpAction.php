<?php
session_start(); 

include './connect.php'; 

// Handle Sign-Up Logic
if (isset($_POST['signUp'])) {
    $patient_name = htmlspecialchars(trim($_POST['patient_name']));
    $phone_number = htmlspecialchars(trim($_POST['phone_number']));
    $identification_number = htmlspecialchars(trim($_POST['ic'])); 
    $password = trim($_POST['password']);

    // Basic validation
    if (empty($patient_name) || empty($phone_number) || empty($identification_number) || empty($password)) {
        $_SESSION['error'] = "All fields are required.";
        header("Location: pages/sign_up.php");
        exit();
    }

    // Determine gender from last digit of IC
    $lastDigit = substr($identification_number, -1);
    $gender = (intval($lastDigit) % 2 === 0) ? 'female' : 'male';

    // Hash the password securely
    $hashedPassword = password_hash($password, PASSWORD_BCRYPT);

    // Check for existing IC or phone number
    $stmt = $conn->prepare("SELECT * FROM patient WHERE ic = ? OR phone_number = ?");
    $stmt->bind_param("ss", $identification_number, $phone_number);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['error'] = "User with this IC or phone number already exists.";
        header("Location: signup.php");
        exit();
    }

    // Insert into database
    $insertStmt = $conn->prepare("INSERT INTO patient (patient_name, phone_number, password_hash, ic, gender, status) VALUES (?, ?, ?, ?, ?, 'pending')");
    $insertStmt->bind_param("sssss", $patient_name, $phone_number, $hashedPassword, $identification_number, $gender);

    if ($insertStmt->execute()) {
        $_SESSION['success'] = "Sign up successful! You can now log in.";
        header("Location: pages/login.php");
        exit();
    } else {
        $_SESSION['error'] = "Something went wrong during registration.";
        header("Location: pages/sign_up.php");
        exit();
    }
}

$conn->close();
