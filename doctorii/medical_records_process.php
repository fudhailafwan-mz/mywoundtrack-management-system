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
    $ExudateDRY = $_POST['ExudateDRY'];
    $exudate_level = $_POST['exudate_level'];
    $infected = $_POST['infected_wound'];
    $cleaning_solution = $_POST['cleaning_solution'];
    $dressing_material = $_POST['cleaning_material'];
    $next_plan = $_POST['treatment_plan'];
    $cleaned_by = $_POST['cleaned_by'];
    
    // Get checkbox values (1 if checked, 0 if not)
    $wound_edge_healthy = isset($_POST['wound_edge_healthy']) ? 1 : 0;
    $wound_edge_dehydration = isset($_POST['wound_edge_dehydration']) ? 1 : 0;
    $wound_edge_rolled = isset($_POST['wound_edge_rolled']) ? 1 : 0;
    $wound_edge_maceration = isset($_POST['wound_edge_maceration']) ? 1 : 0;
    $wound_edge_undermining = isset($_POST['wound_edge_undermining']) ? 1 : 0;

    $periwound_healthy = isset($_POST['periwound_healthy']) ? 1 : 0;
    $periwound_maceration = isset($_POST['periwound_maceration']) ? 1 : 0;
    $periwound_excoriation = isset($_POST['periwound_excoriation']) ? 1 : 0;
    $periwound_dry = isset($_POST['periwound_dry']) ? 1 : 0;
    $periwound_hyperkeratosis = isset($_POST['periwound_hyperkeratosis']) ? 1 : 0;
    $periwound_callus = isset($_POST['periwound_callus']) ? 1 : 0;
    $periwound_eczema = isset($_POST['periwound_eczema']) ? 1 : 0;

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
        
        // Dynamic query building to ensure column-value match
        $columns = [
            'patient_id', 'doctor_id', 'diabetes_status', 'wound_type', 'general_wound_area',
            'specific_wound_area', 'date', 'length', 'width', 'depth',
            'necrotic', 'slough', 'granulation', 'epithelial',
            'ExudateDRY', 'exudate_level', 'infected', 'cleaning_solution', 'dressing_material',
            'next_plan', 'cleaned_by', 'wound_image',
            'wound_edge_healthy', 'wound_edge_dehydration', 'wound_edge_rolled',
            'wound_edge_maceration', 'wound_edge_undermining',
            'periwound_healthy', 'periwound_maceration', 'periwound_excoriation',
            'periwound_dry', 'periwound_hyperkeratosis', 'periwound_callus', 'periwound_eczema'
        ];
        
        $placeholders = implode(',', array_fill(0, count($columns), '?'));
        $query = "INSERT INTO medical_record (" . implode(',', $columns) . ") VALUES ($placeholders)";
        
        $stmt = $conn->prepare($query);
        
        // Determine parameter types dynamically
        $types = '';
        $values = [];
        
        foreach ($columns as $column) {
            $value = ${str_replace(' ', '_', $column)}; // Convert to variable name
            if (is_int($value)) {
                $types .= 'i';
            } elseif (is_float($value)) {
                $types .= 'd';
            } else {
                $types .= 's';
            }
            $values[] = $value;
        }
        
        $stmt->bind_param($types, ...$values);
        
        if ($stmt->execute()) {
            header("Location: medical_record.php?success=Medical record added successfully");
            exit();
        } else {
            header("Location: medical_record.php?error=Failed to add medical record: " . $conn->error);
            exit();
        }
    } else {
        header("Location: medical_record.php?error=Patient not found");
        exit();
    }
} else {
    header("Location: medical_record.php");
    exit();
}
?>