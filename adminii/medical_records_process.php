<?php
session_start();
include '../connect.php';

// Check if user is logged in as doctor
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    header("Location: ../pages/login.php");
    exit();
}

// Function to handle file upload
function handleFileUpload($file, $patient_id) {
    $target_dir = "../uploads/medical_records/";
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

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get form data
    $ic = $_POST['ic'];
    $doctor_id = $_POST['doctor_id'];
    $diabetes_status = $_POST['diabetes_status'];
    $wound_type = $_POST['wound_type'];
    $general_wound_area = $_POST['general_wound_area'];
    $specific_wound_area = $_POST['specific_wound_area'];
    $date = $_POST['date'];
    $length = $_POST['wound_length'];
    $width = $_POST['wound_width'];
    $depth = $_POST['wound_depth'];
    $necrotic = $_POST['necrotic_tissue'];
    $slough = $_POST['slough'];
    $granulation = $_POST['granulation_tissue'];
    $epithelial = $_POST['epithelial_tissue'];
    $exudate_level = $_POST['exudate_level'];
    $infected = $_POST['infected_wound'];
    $cleaning_solution = $_POST['cleaning_fluid'];
    $dressing_material = $_POST['cleaning_material'];
    $next_plan = $_POST['treatment_plan'];
    $cleaned_by = $_POST['cleaned_by'];
    
    // Get patient_id from IC number
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
    $stmt->bind_param("s", $ic);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $patient_id = $row['patient_id'];
        
        // Handle file upload if present
        $wound_image = null;
        if (isset($_FILES['wound_image']) && $_FILES['wound_image']['error'] == 0) {
            $wound_image = handleFileUpload($_FILES['wound_image'], $patient_id);
        }
        
        // Insert medical record
        $stmt = $conn->prepare("INSERT INTO medical_record (
            patient_id, doctor_id, diabetes_status, wound_type, general_wound_area,
            specific_wound_area, date, length, width, depth,
            necrotic, slough, granulation, epithelial,
            exudate_level, infected, cleaning_solution, dressing_material,
            next_plan, cleaned_by, wound_image
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        
        $stmt->bind_param("iisssssddddddddssssss", 
            $patient_id, $doctor_id, $diabetes_status, $wound_type, $general_wound_area,
            $specific_wound_area, $date, $length, $width, $depth,
            $necrotic, $slough, $granulation, $epithelial,
            $exudate_level, $infected, $cleaning_solution, $dressing_material,
            $next_plan, $cleaned_by, $wound_image
        );
        
        if ($stmt->execute()) {
            header("Location: medical_record.php?success=Medical record added successfully");
        } else {
            header("Location: medical_record.php?error=Failed to add medical record");
        }
    } else {
        header("Location: medical_record.php?error=Patient not found");
    }
} else {
    header("Location: medical_record.php");
}
?> 