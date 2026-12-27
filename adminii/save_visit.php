<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'administrator') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

include '../connect.php';

// Get form data
$ic = trim($_POST['ic']);
$assessment_date = trim($_POST['assessment_date']);
$chief_complaint = trim($_POST['chief_complaint']);
$diabetes_status = trim($_POST['diabetes']);
$hypertension_status = trim($_POST['hypertension']);
$peripheral_venous = trim($_POST['peripheral_venous']);
$diabetes_value = trim($_POST['diabetes_value']);
$bmi = trim($_POST['bmi']);
$autoimmune_disease = $_POST['autoimmune_disease'] ?? '';
$cancer_malignancy = $_POST['cancer_malignancy'] ?? '';
$smoker = $_POST['smoker'] ?? '';
$other_disease = trim($_POST['other_disease']);
$current_dressing = $_POST['current_dressing'] ?? '';
$social_history = $_POST['social_history'] ?? '';
$bp_vital_sign = $_POST['bp_vital_sign'] ?? '';
$hr_vital_sign = $_POST['hr_vital_sign'] ?? '';
$spo2_vital_sign = $_POST['spo2_vital_sign'] ?? '';
$temp_vital_sign = $_POST['temp_vital_sign'] ?? '';
$rbs_vital_sign = $_POST['rbs_vital_sign'] ?? '';
$pain_score = $_POST['pain_score'] ?? '';
$bil_luka = trim($_POST['bil_luka']);
$panjang_cm = trim($_POST['panjang_cm']);
$lebar_cm = trim($_POST['lebar_cm']);
$dalam_cm = trim($_POST['dalam_cm']);
$t_penilaian = $_POST['t_penilaian'] ?? '';
$i_penilaian = $_POST['i_penilaian'] ?? '';
$m_penilaian = $_POST['m_penilaian'] ?? '';
$e_penilaian = $_POST['e_penilaian'] ?? '';
$blood_test = $_POST['blood_test'] ?? '';
$xray_test = $_POST['xray_test'] ?? '';
$culture_test = $_POST['culture_test'] ?? '';
$cancer_wound = $_POST['cancer_wound'] ?? '';
$pressure_ulcer = $_POST['pressure_ulcer'] ?? '';
$diabetic_ulcer = $_POST['diabetic_ulcer'] ?? '';
$venous_ulcer = $_POST['venous_ulcer'] ?? '';
$surgical_wound = $_POST['surgical_wound'] ?? '';
$traumatic_wound = trim($_POST['traumatic_wound'] ?? '');
$burns = trim($_POST['burns'] ?? '');
$other_wound = trim($_POST['other_wound'] ?? '');

try {
    // Validate required fields
    $required_fields = [
        'ic' => 'NRIC Number',
        'assessment_date' => 'Assessment Date',
        'chief_complaint' => 'Chief Complaint',
        'diabetes' => 'Diabetes Status',
        'hypertension' => 'Hypertension Status',
        'peripheral_venous' => 'Peripheral Venous Status',
        'diabetes_value' => 'Diabetes Value',
        'bmi' => 'BMI',
        'bil_luka' => 'Bil Luka',
        'panjang_cm' => 'Length (cm)',
        'lebar_cm' => 'Width (cm)',
        'dalam_cm' => 'Depth (cm)',
        'other_disease' => 'Other Disease'
    ];

    foreach ($required_fields as $field => $label) {
        if (empty($_POST[$field])) {
            throw new Exception("$label is required");
        }
    }

    // Validate numeric fields
    $numeric_fields = [
        'diabetes_value' => 'Diabetes Value',
        'bmi' => 'BMI',
        'panjang_cm' => 'Length (cm)',
        'lebar_cm' => 'Width (cm)',
        'dalam_cm' => 'Depth (cm)'
    ];

    foreach ($numeric_fields as $field => $label) {
        if (!is_numeric($_POST[$field]) || $_POST[$field] < 0) {
            throw new Exception("$label must be a positive number");
        }
    }

    // Validate date format
    if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $assessment_date)) {
        throw new Exception("Invalid date format. Please use YYYY-MM-DD");
    }

    // Start transaction
    $conn->begin_transaction();

    // Get patient_id from IC number
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }
    
    $stmt->bind_param("s", $ic);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows === 0) {
        throw new Exception("Patient not found");
    }
    
    $row = $result->fetch_assoc();
    $patient_id = $row['patient_id'];

    // Insert wound assessment record
    $stmt = $conn->prepare("INSERT INTO wound_assessment (
        patient_id, 
        assessment_date, 
        diabetes,
        hypertension,
        peripheral_venous,
        diabetes_value,
        bmi,
        autoimmune_disease,
        cancer_malignancy,
        smoker,
        other_disease,
        current_dressing,
        social_history
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        throw new Exception("Database error: " . $conn->error);
    }

    $stmt->bind_param(
        "issssssssssss", 
        $patient_id, 
        $assessment_date, 
        $diabetes_status,
        $hypertension_status,
        $peripheral_venous,
        $diabetes_value,
        $bmi,
        $autoimmune_disease,
        $cancer_malignancy,
        $smoker,
        $other_disease,
        $current_dressing,
        $social_history
    );

    if (!$stmt->execute()) {
        throw new Exception("Error saving wound assessment: " . $stmt->error);
    }

    // Commit transaction
    $conn->commit();
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'message' => 'Wound assessment saved successfully']);

} catch (Exception $e) {
    // Rollback transaction in case of error
    if ($conn->inTransaction()) {
        $conn->rollback();
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
} finally {
    if (isset($stmt)) {
        $stmt->close();
    }
}

$conn->close();
?> 