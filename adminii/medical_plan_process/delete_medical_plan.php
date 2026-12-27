<?php
session_start();
include '../../connect.php';

// Check if user is logged in and is a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if required parameters are present
if (!isset($_POST['plan_id']) || !isset($_POST['record_id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing required parameters']);
    exit();
}

$plan_id = $_POST['plan_id'];
$record_id = $_POST['record_id'];

try {
    // Start transaction
    $conn->begin_transaction();

    // Delete from wound_care_plan table
    $stmt = $conn->prepare("DELETE FROM wound_care_plan WHERE plan_id = ? AND record_id = ?");
    $stmt->bind_param("ii", $plan_id, $record_id);
    $stmt->execute();

    // Check if any rows were affected
    if ($stmt->affected_rows > 0) {
        // Commit transaction
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Medical plan deleted successfully']);
    } else {
        // Rollback transaction
        $conn->rollback();
        echo json_encode(['success' => false, 'message' => 'No medical plan found with the given ID']);
    }
} catch (Exception $e) {
    // Rollback transaction in case of error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error deleting medical plan: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?> 