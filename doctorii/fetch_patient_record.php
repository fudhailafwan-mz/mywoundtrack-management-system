<?php
include '../connect.php'; // adjust path as needed

header('Content-Type: application/json');

if (isset($_GET['nric'])) {
    $nric = $_GET['nric'];

    // Check if patient with that NRIC exists
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE nric = ?");
    $stmt->bind_param("s", $nric);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $patient = $result->fetch_assoc();
        $patient_id = $patient['patient_id'];

        // Optionally, get related medical record dates
        $record_stmt = $conn->prepare("SELECT id, date FROM medical_record WHERE patient_id = ?");
        $record_stmt->bind_param("i", $patient_id);
        $record_stmt->execute();
        $record_result = $record_stmt->get_result();

        $records = [];
        while ($row = $record_result->fetch_assoc()) {
            $records[] = $row;
        }

        echo json_encode([
            'success' => true,
            'patient_id' => $patient_id,
            'records' => $records
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Patient not found'
        ]);
    }
} else {
    echo json_encode([
        'success' => false,
        'message' => 'No NRIC provided'
    ]);
}
?>
