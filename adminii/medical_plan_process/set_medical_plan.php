<?php
session_start();
include '../../connect.php';

// Check if user is logged in and is an administrator
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Check if required fields are present
if (!isset($_POST['ic']) || !isset($_POST['doctor_id'])) {
    echo json_encode(['success' => false, 'message' => 'Patient IC number and doctor ID are required']);
    exit();
}

try {
    // Start transaction
    $conn->begin_transaction();

    // Get doctor_id from POST data (assigned by administrator)
    $doctor_id = $_POST['doctor_id'];

    // Verify the doctor exists
    $stmt = $conn->prepare("SELECT doctor_id FROM doctor WHERE doctor_id = ?");
    $stmt->bind_param("i", $doctor_id);
    $stmt->execute();
    if ($stmt->get_result()->num_rows === 0) {
        throw new Exception("Selected doctor not found");
    }

    // Check if patient exists and get patient_id
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
    $stmt->bind_param("s", $_POST['ic']);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        throw new Exception("Patient with IC number " . $_POST['ic'] . " not found");
    }

    $patient = $result->fetch_assoc();
    $patient_id = $patient['patient_id'];

    // Handle record_id - either use existing or create new
    if (isset($_POST['record_id']) && !empty($_POST['record_id'])) {
        // Use existing record
        $record_id = $_POST['record_id'];
        
        // Verify the record exists and belongs to the patient
        $stmt = $conn->prepare("SELECT id FROM medical_record WHERE id = ? AND patient_id = ?");
        $stmt->bind_param("ii", $record_id, $patient_id);
        $stmt->execute();
        if ($stmt->get_result()->num_rows === 0) {
            throw new Exception("Invalid medical record selected");
        }
    } else {
        // Create new medical record
        $stmt = $conn->prepare("INSERT INTO medical_record (patient_id, doctor_id, date) VALUES (?, ?, NOW())");
        $stmt->bind_param("ii", $patient_id, $doctor_id);
        $stmt->execute();
        $record_id = $conn->insert_id;
    }

    // Prepare the wound care plan insert statement
    $fields = [
        'superoxidise_solution', 'water_for_irrigation', 'phmb', 'polydone_iodine',
        'octenidine_dihydrochloride', 'other_cleansing', 'hydrogel', 'collagen',
        'anti_microbial_gel', 'polymeric_membrane_dressing', 'alginate_gel',
        'foam_primary', 'other_primary', 'tulle_dressing', 'film_dressing',
        'alginate', 'polymeric_membrane', 'foam_secondry', 'gauze_gamgee',
        'other_secondry', 'aqueous_cream', 'zinc_oxide', 'collagen_lotion',
        'barrier_spray_cream', 'other_skin_protection', 'compression_bandage',
        'personal_hygiene', 'turning_and_positioning', 'sign_of_wound_infection',
        'wound_site_advice', 'nutritional', 'other_patient_education',
        'dietitian', 'rehabilitation_staff', 'social_work_education',
        'hospital_pharmacist'
    ];

    $values = [];
    $types = '';
    $params = [];

    // Add record_id, doctor_id, and patient_id first
    $values[] = $record_id;
    $values[] = $doctor_id;
    $values[] = $patient_id;
    $types .= 'iii';

    // Process each field
    foreach ($fields as $field) {
        $values[] = isset($_POST[$field]) ? 'Yes' : 'No';
        $types .= 's';
    }

    // Create placeholders for the SQL query
    $placeholders = str_repeat('?,', count($values));
    $placeholders = rtrim($placeholders, ',');

    // Prepare the SQL query
    $sql = "INSERT INTO wound_care_plan (record_id, doctor_id, patient_id, " . implode(', ', $fields) . ") 
            VALUES ($placeholders)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param($types, ...$values);
    $stmt->execute();

    // Commit transaction
    $conn->commit();

    // Return success response
    echo json_encode(['success' => true, 'message' => 'Medical plan created successfully']);
} catch (Exception $e) {
    // Rollback transaction in case of error
    $conn->rollback();
    echo json_encode(['success' => false, 'message' => 'Error creating medical plan: ' . $e->getMessage()]);
}

$stmt->close();
$conn->close();
?> 