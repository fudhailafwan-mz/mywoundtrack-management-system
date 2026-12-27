<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrator') {
    header('Content-Type: application/json');
    echo json_encode(['exists' => false, 'message' => 'Unauthorized access']);
    exit();
}

include '../connect.php';

// Get IC number from POST data
$ic = isset($_POST['ic']) ? trim($_POST['ic']) : '';

if (empty($ic)) {
    header('Content-Type: application/json');
    echo json_encode(['exists' => false, 'message' => 'NRIC number is required']);
    exit();
}

try {
    // Check if patient exists
    $stmt = $conn->prepare("SELECT patient_id, patient_name FROM patient WHERE ic = ?");
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $ic);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        // Patient exists
        $patient = $result->fetch_assoc();
        header('Content-Type: application/json');
        echo json_encode([
            'exists' => true,
            'message' => 'Patient found',
            'patient_id' => $patient['patient_id'],
            'patient_name' => $patient['patient_name']
        ]);
    } else {
        // Patient does not exist
        header('Content-Type: application/json');
        echo json_encode([
            'exists' => false,
            'message' => 'Patient not found'
        ]);
    }
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode([
        'exists' => false,
        'message' => 'Error checking patient: ' . $e->getMessage()
    ]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
    $conn->close();
}
?> 