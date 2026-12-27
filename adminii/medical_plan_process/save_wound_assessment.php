<?php
session_start();
include '../../connect.php';

// Check if user is logged in and is a doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Get form data
$patient_id = $_POST['patient_id'] ?? '';
$assessment_date = $_POST['assessment_date'] ?? '';
$diabetes_status = $_POST['diabetes_status'] ?? '';
$hypertension_status = $_POST['hypertension_status'] ?? '';
$peripheral_venous = $_POST['peripheral_venous'] ?? '';
$diabetes_value = $_POST['diabetes_value'] ?? '';
$BMI = $_POST['BMI'] ?? '';
$autoimmune_disease = $_POST['autoimmune_disease'] ?? '';
$cancer_malignancy = $_POST['cancer_malignancy'] ?? '';
$smoker = $_POST['smoker'] ?? '';
$other_disease = $_POST['other_disease'] ?? '';
$current_dressing = $_POST['current_dressing'] ?? '';
$medication_history = $_POST['medication_history'] ?? '';
$social_history = $_POST['social_history'] ?? '';

// Validate required fields
if (empty($patient_id) || empty($assessment_date) || empty($diabetes_status) || 
    empty($hypertension_status) || empty($peripheral_venous) || empty($diabetes_value) || 
    empty($BMI) || empty($autoimmune_disease) || empty($cancer_malignancy) || 
    empty($smoker) || empty($other_disease) || empty($current_dressing) || 
    empty($medication_history) || empty($social_history)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required']);
    exit();
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Insert wound assessment record
    $stmt = $conn->prepare("INSERT INTO wound_assessment (
        patient_id, 
        assessment_date, 
        diabetes_status,
        hypertension_status,
        peripheral_venous,
        diabetes_value,
        BMI,
        autoimmune_disease,
        cancer_malignancy,
        smoker,
        other_disease,
        current_dressing,
        medication_history,
        social_history
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "isssssssssssss", 
        $patient_id, 
        $assessment_date, 
        $diabetes_status,
        $hypertension_status,
        $peripheral_venous,
        $diabetes_value,
        $BMI,
        $autoimmune_disease,
        $cancer_malignancy,
        $smoker,
        $other_disease,
        $current_dressing,
        $medication_history,
        $social_history
    );

    if ($stmt->execute()) {
        // Commit transaction
        $conn->commit();
        echo json_encode(['success' => true, 'message' => 'Wound assessment saved successfully']);
    } else {
        throw new Exception("Failed to save wound assessment");
    }
} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error saving wound assessment: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?> 