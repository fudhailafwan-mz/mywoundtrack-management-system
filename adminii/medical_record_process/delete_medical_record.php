<?php
session_start();
include '../../connect.php';

// Check if user is logged in as an administrator
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    echo json_encode(['success' => false, 'message' => 'You do not have permission to delete medical records. Please contact your administrator.']);
    exit();
}

// Get the POST data
$patient_id = isset($_POST['patient_id']) ? $_POST['patient_id'] : '';
$date = isset($_POST['date']) ? $_POST['date'] : '';

// Validate input
if (empty($patient_id) || empty($date)) {
    echo json_encode(['success' => false, 'message' => 'Required information is missing. Please try again.']);
    exit();
}

try {
    // First, get the wound image path if it exists
    $stmt = $conn->prepare("SELECT wound_image FROM medical_record WHERE patient_id = ? AND date = ?");
    $stmt->bind_param("is", $patient_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Get the medical record ID
    $stmt = $conn->prepare("SELECT id FROM medical_record WHERE patient_id = ? AND date = ?");
    $stmt->bind_param("is", $patient_id, $date);
    $stmt->execute();
    $record_result = $stmt->get_result();
    $record = $record_result->fetch_assoc();
    
    if ($record) {
        // First delete related wound care plans
        $stmt = $conn->prepare("DELETE FROM wound_care_plan WHERE record_id = ?");
        $stmt->bind_param("i", $record['id']);
        $stmt->execute();
        
        // Then delete the medical record
        $stmt = $conn->prepare("DELETE FROM medical_record WHERE patient_id = ? AND date = ?");
        $stmt->bind_param("is", $patient_id, $date);
        
        if ($stmt->execute()) {
            // If there was an image, delete it from the server
            if ($row && !empty($row['wound_image'])) {
                $image_path = '../../uploads/medical_records/' . $row['wound_image'];
                if (file_exists($image_path)) {
                    unlink($image_path);
                }
            }
            echo json_encode(['success' => true, 'message' => 'Medical record has been successfully deleted.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Unable to delete the medical record. Please try again or contact support if the problem persists.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'The medical record you are trying to delete could not be found. It may have already been deleted.']);
    }
} catch (Exception $e) {
    if (strpos($e->getMessage(), 'foreign key constraint') !== false) {
        echo json_encode(['success' => false, 'message' => 'This medical record is linked to a wound treatment plan. To delete this record, you need to:<br><br>1. Go to the Wound Treatment Plan section<br>2. Find and delete the associated treatment plan<br>3. Then try deleting this medical record again<br><br>If you need assistance, please contact the system administrator.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'An unexpected error occurred. Please try again or contact support if the problem persists.']);
    }
}
?> 