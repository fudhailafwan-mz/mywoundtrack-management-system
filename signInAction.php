<?php
session_start(); 
include './connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['signIn'])) {
    $phone = trim($_POST['phone_number']);
    $password = $_POST['password'];

    if (empty($phone) || empty($password)) {
        $_SESSION['error_message'] = "Phone number and password are required.";
        header("Location: pages/login.php");
        exit();
    }

    // Admin Sign In (Hardcoded - no DB)
    if ($phone === '012345678' && $password === 'admin123') {
        $_SESSION['user_id'] = 'Admin';
        $_SESSION['role'] = 'administrator';
        $_SESSION['success_message'] = "Login successful!";
        session_regenerate_id(true);
        header("Location: adminii/index.php");
        exit();
    }

    // Patient login
    $stmt = $conn->prepare("SELECT patient_id, patient_name, phone_number, password_hash FROM patient WHERE phone_number = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['patient_id'];
            $_SESSION['user_name'] = $user['patient_name'];
            $_SESSION['role'] = 'patient';
            $_SESSION['success_message'] = "Welcome back, " . $user['patient_name'] . "!";
            session_regenerate_id(true);
            header("Location: patient/index.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Incorrect password.";
            header("Location: pages/login.php");
            exit();
        }
    }

    // Doctor login
    $stmt = $conn->prepare("SELECT doctor_id, doctor_name, phone_number, password_hash FROM doctor WHERE phone_number = ?");
    $stmt->bind_param("s", $phone);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {
            $_SESSION['user_id'] = $user['doctor_id'];
            $_SESSION['user_name'] = $user['doctor_name'];
            $_SESSION['role'] = 'doctor';
            $_SESSION['success_message'] = "Welcome back, Dr. " . $user['doctor_name'] . "!";
            session_regenerate_id(true);
            header("Location: doctorii/index.php");
            exit();
        } else {
            $_SESSION['error_message'] = "Incorrect password.";
            header("Location: pages/login.php");
            exit();
        }
    }

    // If not found in any table
    $_SESSION['error_message'] = "Phone number not found.";
    header("Location: pages/login.php");
    exit();
}

$conn->close();
?>
