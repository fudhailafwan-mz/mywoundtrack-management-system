<?php
session_start();
include '../connect.php';

// Add Appointments
$patient_ic = $conn->real_escape_string($_POST['patient_ic']);
$appointment_date = $conn->real_escape_string($_POST['appointment_date']);
$appointment_time = $conn->real_escape_string($_POST['appointment_time']);
$appointment_notes = $conn->real_escape_string($_POST['appointment_notes']);
$doctor_id = $_SESSION['user_id'];
$patient_check_sql = "SELECT patient_id FROM patient WHERE ic = ?";
$stmt = $conn->prepare($patient_check_sql);
$stmt->bind_param("s", $patient_ic);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $patient_id = $row['patient_id'];
    $insert_sql = "INSERT INTO appointment (doctor_id, patient_id, appointment_date, appointment_time, appointment_notes, status) VALUES (?, ?, ?, ?, ?, 'pending')";
    $insert_stmt = $conn->prepare($insert_sql);
    $insert_stmt->bind_param("iisss", $doctor_id, $patient_id, $appointment_date, $appointment_time, $appointment_notes);
    if ($insert_stmt->execute()) { 
        $_SESSION['success_message'] = "Appointment successfully added!";
        header("Location: appointment_management.php");
        exit();
    } else {
        $_SESSION['error_message'] = "Failed to add appointment.";
        header("Location: appointment_management.php");
        exit();
    }
} else {
    $_SESSION['error_message'] = "Patient NRIC not found. Please register the patient first.";
    header("Location: appointment_management.php");
    exit();
}


// Medical Record






$conn->close();
?>