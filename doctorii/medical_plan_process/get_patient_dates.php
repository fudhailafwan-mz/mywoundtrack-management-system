<?php
session_start();
include '../../connect.php';

// Check if user is logged in and is a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if IC number is provided
if (!isset($_GET['ic'])) {
    echo json_encode(['success' => false, 'message' => 'IC number is required']);
    exit();
}

try {
    // Get patient_id from IC number
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
    $stmt->bind_param("s", $_GET['ic']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        echo json_encode(['success' => false, 'message' => 'Patient not found']);
        exit();
    }

    $patient = $result->fetch_assoc();
    $patient_id = $patient['patient_id'];

    // Get medical records for this patient
    $stmt = $conn->prepare("
        SELECT id as record_id, DATE_FORMAT(date, '%Y-%m-%d %H:%i') as date 
        FROM medical_record 
        WHERE patient_id = ? 
        ORDER BY date DESC
    ");
    $stmt->bind_param("i", $patient_id);
    $stmt->execute();
    $result = $stmt->get_result();

    $dates = [];
    while ($row = $result->fetch_assoc()) {
        $dates[] = $row;
    }

    echo json_encode([
        'success' => true,
        'dates' => $dates
    ]);

} catch (Exception $e) {
    echo json_encode([
        'success' => false,
        'message' => 'Error fetching dates: ' . $e->getMessage()
    ]);
}

$stmt->close();
$conn->close();
?> 