<?php
session_start();
include '../../connect.php';

// Check if user is logged in as a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

if (!isset($_POST['patient_id']) || !isset($_POST['record_id'])) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Required parameters not provided']);
    exit();
}

$patient_id = $_POST['patient_id'];
$record_id = $_POST['record_id'];
$doctor_id = $_SESSION['user_id'];

// Delete the specific medical record
$stmt = $conn->prepare("DELETE FROM medical_record WHERE id = ? AND patient_id = ? AND doctor_id = ?");
$stmt->bind_param("iii", $record_id, $patient_id, $doctor_id);

if ($stmt->execute()) {
    header('Content-Type: application/json');
    echo json_encode(['success' => true]);
} else {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Failed to delete medical record']);
}
?> 