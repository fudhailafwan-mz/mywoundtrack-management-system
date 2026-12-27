<?php
session_start();
include '../../connect.php';

// Check if user is logged in as administrator
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    header("Location: ../../pages/login.php");
    exit();
}

// Function to handle file upload
function handleFileUpload($file, $patient_id) {
    $target_dir = "../../uploads/medical_records/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $file_extension = strtolower(pathinfo($file["name"], PATHINFO_EXTENSION));
    $new_filename = $patient_id . "_" . time() . "." . $file_extension;
    $target_file = $target_dir . $new_filename;
    
    // Check if file is an actual image
    $check = getimagesize($file["tmp_name"]);
    if($check === false) {
        return false;
    }
    
    // Check file size (5MB max)
    if ($file["size"] > 5000000) {
        return false;
    }
    
    // Allow certain file formats
    if($file_extension != "jpg" && $file_extension != "png" && $file_extension != "jpeg") {
        return false;
    }
    
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $new_filename;
    }
    return false;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        // Validate required fields
        $required_fields = [
            'ic' => 'NRIC Number',
            'cleaned_by' => 'Cleaned By',
            'diabetes_status' => 'Diabetes Status',
            'wound_type' => 'Wound Type',
            'general_wound_area' => 'General Wound Area',
            'specific_wound_area' => 'Specific Wound Area',
            'date' => 'Date',
            'length' => 'Length',
            'width' => 'Width',
            'depth' => 'Depth',
            'necrotic' => 'Necrotic Tissue',
            'slough' => 'Slough',
            'granulation' => 'Granulation Tissue',
            'epithelial' => 'Epithelial Tissue',
            'exudate_level' => 'Exudate Level',
            'infected' => 'Infected Status',
            'cleaning_solution' => 'Cleaning Solution',
            'dressing_material' => 'Dressing Material',
            'next_plan' => 'Next Plan'
        ];

        foreach ($required_fields as $field => $label) {
            if (empty($_POST[$field])) {
                throw new Exception("$label is required");
            }
        }

        // Validate numeric fields
        $numeric_fields = [
            'length' => 'Length',
            'width' => 'Width',
            'depth' => 'Depth',
            'necrotic' => 'Necrotic Tissue',
            'slough' => 'Slough',
            'granulation' => 'Granulation Tissue',
            'epithelial' => 'Epithelial Tissue'
        ];

        foreach ($numeric_fields as $field => $label) {
            if (!is_numeric($_POST[$field]) || $_POST[$field] < 0) {
                throw new Exception("$label must be a positive number");
            }
        }

        // Validate date format
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['date'])) {
            throw new Exception("Invalid date format. Please use YYYY-MM-DD");
        }

        // Get patient_id from IC number
        $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("s", $_POST['ic']);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows === 0) {
            throw new Exception("Patient not found");
        }
        
        $row = $result->fetch_assoc();
        $patient_id = $row['patient_id'];
        
        // Handle file upload if present
        $wound_image = null;
        if (isset($_FILES['wound_image']) && $_FILES['wound_image']['error'] == 0) {
            $wound_image = handleFileUpload($_FILES['wound_image'], $patient_id);
        }
        
        // Insert medical record
        $stmt = $conn->prepare("INSERT INTO medical_record (
            patient_id, cleaned_by, diabetes_status, wound_type, general_wound_area,
            specific_wound_area, date, length, width, depth,
            necrotic, slough, granulation, epithelial,
            exudate_level, infected, cleaning_solution, dressing_material,
            next_plan, wound_image
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("iisssssddddddddsssss", 
            $patient_id, $_POST['cleaned_by'], $_POST['diabetes_status'], $_POST['wound_type'], $_POST['general_wound_area'],
            $_POST['specific_wound_area'], $_POST['date'], $_POST['length'], $_POST['width'], $_POST['depth'],
            $_POST['necrotic'], $_POST['slough'], $_POST['granulation'], $_POST['epithelial'],
            $_POST['exudate_level'], $_POST['infected'], $_POST['cleaning_solution'], $_POST['dressing_material'],
            $_POST['next_plan'], $wound_image
        );
        
        if ($stmt->execute()) {
            header("Location: ../medical_record.php?success=Medical record added successfully");
        } else {
            throw new Exception("Failed to add medical record: " . $stmt->error);
        }
    } catch (Exception $e) {
        header("Location: ../medical_record.php?error=" . urlencode($e->getMessage()));
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
    }
} else {
    header("Location: ../medical_record.php");
}
?> 