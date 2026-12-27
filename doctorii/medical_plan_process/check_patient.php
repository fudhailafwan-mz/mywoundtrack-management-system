<?php
session_start();
include '../../connect.php';

// Check if user is logged in and is a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['exists' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if patient_id is provided
if (!isset($_GET['patient_id'])) {
    echo json_encode(['exists' => false, 'message' => 'Patient ID is required']);
    exit();
}

$patient_id = $_GET['patient_id'];

try {
    // Check if patient exists
    $stmt = $conn->prepare("SELECT patient_id, patient_name FROM patient WHERE patient_id = ?");
    $stmt->bind_param("s", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        echo json_encode([
            'exists' => true,
            'patient_id' => $patient['patient_id'],
            'patient_name' => $patient['patient_name']
        ]);
    } else {
        echo json_encode(['exists' => false, 'message' => 'Patient not found']);
    }
} catch (Exception $e) {
    echo json_encode(['exists' => false, 'message' => 'Error checking patient: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?> 