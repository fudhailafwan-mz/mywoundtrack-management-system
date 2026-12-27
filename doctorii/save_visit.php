<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

include '../connect.php';

// Get form data
$ic = $_POST['ic'] ?? '';
$assessment_date = $_POST['visit_date'] ?? ''; // Using visit_date as assessment_date
$chief_complaint = $_POST['chief_complaint'] ?? '';

$bp_vital_sign = $_POST['blood_pressure'] ?? '';
$hr_vital_sign = $_POST['heart_rate'] ?? 0;
$spo2_vital_sign = $_POST['spo2'] ?? null;
$temp_vital_sign = $_POST['temperature'] ?? 0.0;
$rbs_vital_sign = $_POST['rbs'] ?? null;
$pain_score = $_POST['pain_score'] ?? null;

$diabetes_status = $_POST['diabetes'] ?? '';
$hypertension_status = $_POST['hypertension'] ?? '';
$peripheral_venous = $_POST['peripheral_venous'] ?? '';
$diabetes_value = isset($_POST['diabetes_value']) ? floatval($_POST['diabetes_value']) : 0.00;
$bmi = isset($_POST['bmi']) ? floatval($_POST['bmi']) : 0.00;
$autoimmune_disease = $_POST['autoimmune_disease'] ?? '';
$cancer_malignancy = $_POST['cancer_malignancy'] ?? '';
$smoker = $_POST['smoker'] ?? '';
$other_disease = $_POST['other_disease'] ?? 'CKD';
$current_dressing = $_POST['current_dressing'] ?? '';
$social_history = $_POST['social_history'] ?? '';

// Wound details
$bil_luka = $_POST['bil_luka'] ?? 1;
$panjang_cm = $_POST['panjang_cm'] ?? null;
$lebar_cm = $_POST['lebar_cm'] ?? null;
$dalam_cm = $_POST['dalam_cm'] ?? null;

// Wound classification scores
$t_penilaian = $_POST['t_penilaian'] ?? '';
$i_penilaian = $_POST['i_penilaian'] ?? '';
$m_penilaian = $_POST['m_penilaian'] ?? '';
$e_penilaian = $_POST['e_penilaian'] ?? '';

// Tests
$blood_test = $_POST['blood_test'] ?? '';
$xray_test = $_POST['xray_test'] ?? '';
$culture_test = $_POST['culture_test'] ?? '';

// Wound types
$cancer_wound = $_POST['cancer_wound'] ?? '';
$pressure_ulcer = $_POST['pressure_ulcer'] ?? '';
$diabetic_ulcer = $_POST['diabetic_ulcer'] ?? '';
$venous_ulcer = $_POST['venous_ulcer'] ?? '';
$surgical_wound = $_POST['surgical_wound'] ?? '';
$traumatic_wound = $_POST['traumatic_wound'] ?? '';
$burns = $_POST['burns'] ?? '';
$other_wound = $_POST['other_wound'] ?? '';

// Validate required fields
if (empty($ic) || empty($assessment_date) || empty($chief_complaint)) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Required fields are missing']);
    exit();
}

$conn->begin_transaction();

try {
    // Get patient ID
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
    $stmt->bind_param("s", $ic);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Patient not found");
    }

    $row = $result->fetch_assoc();
    $patient_id = $row['patient_id'];

    // Insert into wound_assessment
    $stmt = $conn->prepare("INSERT INTO wound_assessment (
        patient_id, assessment_date, chief_complaint,
        diabetes, hypertension, peripheral_venous,
        diabetes_value, bmi, autoimmune_disease,
        cancer_malignancy, smoker, other_disease,
        current_dressing, social_history,
        bp_vital_sign, hr_vital_sign, spo2_vital_sign,
        temp_vital_sign, rbs_vital_sign, pain_score,
        bil_luka, panjang_cm, lebar_cm, dalam_cm,
        t_penilaian, i_penilaian, m_penilaian, e_penilaian,
        blood_test, xray_test, culture_test,
        cancer_wound, pressure_ulcer, diabetic_ulcer, venous_ulcer,
        surgical_wound, traumatic_wound, burns, other_wound
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->bind_param(
        "isssssddsssssididiiiiiiissssssssssss",
        $patient_id,
        $assessment_date,
        $chief_complaint,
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
        $social_history,
        $bp_vital_sign,
        $hr_vital_sign,
        $spo2_vital_sign,
        $temp_vital_sign,
        $rbs_vital_sign,
        $pain_score,
        $bil_luka,
        $panjang_cm,
        $lebar_cm,
        $dalam_cm,
        $t_penilaian,
        $i_penilaian,
        $m_penilaian,
        $e_penilaian,
        $blood_test,
        $xray_test,
        $culture_test,
        $cancer_wound,
        $pressure_ulcer,
        $diabetic_ulcer,
        $venous_ulcer,
        $surgical_wound,
        $traumatic_wound,
        $burns,
        $other_wound
    );

    $stmt->execute();
    if ($stmt->error) {
        throw new Exception("Insert error: " . $stmt->error);
    }

    // Optional: update patient status
    $updateStmt = $conn->prepare("UPDATE patient SET status = 'completed' WHERE patient_id = ?");
    $updateStmt->bind_param("i", $patient_id);
    $updateStmt->execute();

    $conn->commit();

    header('Content-Type: application/json');
    echo json_encode([
        'success' => true,
        'message' => 'Wound assessment saved successfully',
        'toast' => [
            'text' => 'Wound assessment saved successfully!',
            'duration' => 3000,
            'gravity' => 'top',
            'position' => 'right',
            'backgroundColor' => 'linear-gradient(to right, #00b09b, #96c93d)'
        ]
    ]);
} catch (Exception $e) {
    $conn->rollback();
    header('Content-Type: application/json');
    echo json_encode([
        'success' => false,
        'message' => 'Error saving wound assessment: ' . $e->getMessage(),
        'toast' => [
            'text' => 'Error saving wound assessment: ' . $e->getMessage(),
            'duration' => 5000,
            'gravity' => 'top',
            'position' => 'right',
            'backgroundColor' => 'linear-gradient(to right, #ff0000, #ff4444)'
        ]
    ]);
}

$conn->close();
