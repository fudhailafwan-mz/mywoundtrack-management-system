<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

include './connect.php';

// Start session to store success message
session_start();

// Check if the form is submitted
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Retrieve form data
    $patient_id = $_POST['patient_id'];
    $appointment_date = $_POST['appointment_date'];
    $appointment_time = $_POST['appointment_time'];
    $status = $_POST['status'];

    // Validate input data
    if (empty($patient_id) || empty($appointment_date) || empty($appointment_time) || empty($status)) {
        echo "All fields except Doctor ID are required.";
        exit;
    }

    // Since doctor_id is not used, we'll insert NULL
    $doctor_id = NULL;

    // Insert data into the appointment table
    $stmt = $conn->prepare("INSERT INTO appointment (patient_id, doctor_id, appointment_date, appointment_time, status) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status);

    // Execute the query
    if ($stmt->execute()) {
        // Set session variable to indicate success
        $_SESSION['appointment_success'] = true;
        
        // Redirect back to the form (correct the path to the actual form location)
        header("Location: ./doctor/temujanji-pesakit.php");
        exit; // Always use exit after header to prevent further execution
    } else {
        echo "Error: " . $stmt->error;
    }

    // Close the statement and connection
    $stmt->close();
    $conn->close();
}
?>
