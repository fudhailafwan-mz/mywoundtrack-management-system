<?php
session_start();
include '../connect.php';

// Check if user is logged in as either admin or doctor
if (!isset($_SESSION['role']) || ($_SESSION['role'] !== 'administrator' && $_SESSION['role'] !== 'doctor')) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'message' => 'Unauthorized access']);
    exit();
}

// Handle viewing medical records
if ($_SERVER['REQUEST_METHOD'] === 'GET' && isset($_GET['patient_id']) && isset($_GET['date'])) {
    $stmt = $conn->prepare("
        SELECT mr.*, p.patient_name, p.ic, p.phone_number, d.doctor_name, d2.doctor_name as cleaned_by_name
        FROM medical_record mr
        JOIN patient p ON mr.patient_id = p.patient_id
        JOIN doctor d ON mr.doctor_id = d.doctor_id
        LEFT JOIN doctor d2 ON mr.cleaned_by = d2.doctor_id
        WHERE mr.patient_id = ? AND mr.date = ?
    ");
    $stmt->bind_param("is", $_GET['patient_id'], $_GET['date']);
    $stmt->execute();
    $result = $stmt->get_result();
    $record = $result->fetch_assoc();
    
    if ($record) {
        // Format the data for display
        $html = "
            <div class='space-y-6'>
                <!-- Patient Information -->
                <div class='bg-white p-6 rounded-lg shadow-sm border border-gray-200'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-4'>Patient Information</h3>
                    <div class='grid grid-cols-1 md:grid-cols-3 gap-4'>
                        <div>
                            <p class='text-sm text-gray-600'>Name</p>
                            <p class='font-medium'>" . htmlspecialchars($record['patient_name']) . "</p>
                        </div>
                        <div>
                            <p class='text-sm text-gray-600'>IC Number</p>
                            <p class='font-medium'>" . htmlspecialchars($record['ic']) . "</p>
                        </div>
                        <div>
                            <p class='text-sm text-gray-600'>Phone</p>
                            <p class='font-medium'>" . htmlspecialchars($record['phone_number']) . "</p>
                        </div>
                    </div>
                </div>

                <!-- Doctor Information -->
                <div class='bg-white p-6 rounded-lg shadow-sm border border-gray-200'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-4'>Doctor Information</h3>
                    <div class='grid grid-cols-1 md:grid-cols-2 gap-4'>
                        <div>
                            <p class='text-sm text-gray-600'>Assigned Doctor</p>
                            <p class='font-medium'>" . htmlspecialchars($record['doctor_name']) . "</p>
                        </div>
                        <div>
                            <p class='text-sm text-gray-600'>Date</p>
                            <p class='font-medium'>" . htmlspecialchars($record['date']) . "</p>
                        </div>
                    </div>
                </div>

                <!-- Wound Information -->
                <div class='bg-white p-6 rounded-lg shadow-sm border border-gray-200'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-4'>Wound Information</h3>
                    <div class='grid grid-cols-1 md:grid-cols-2 gap-6'>
                        <div class='space-y-4'>
                            <div>
                                <p class='text-sm text-gray-600'>Type</p>
                                <p class='font-medium'>" . htmlspecialchars($record['wound_type'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>General Area</p>
                                <p class='font-medium'>" . htmlspecialchars($record['general_wound_area'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>Specific Area</p>
                                <p class='font-medium'>" . htmlspecialchars($record['specific_wound_area'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>Diabetes Status</p>
                                <p class='font-medium'>" . htmlspecialchars($record['diabetes_status'] ?? 'N/A') . "</p>
                            </div>
                        </div>
                        <div class='space-y-4'>
                            <div>
                                <p class='text-sm text-gray-600'>Wound Size (cm)</p>
                                <div class='grid grid-cols-3 gap-4 mt-2'>
                                    <div>
                                        <p class='text-xs text-gray-500'>Length</p>
                                        <p class='font-medium'>" . htmlspecialchars($record['wound_length'] ?? 'N/A') . "</p>
                                    </div>
                                    <div>
                                        <p class='text-xs text-gray-500'>Width</p>
                                        <p class='font-medium'>" . htmlspecialchars($record['wound_width'] ?? 'N/A') . "</p>
                                    </div>
                                    <div>
                                        <p class='text-xs text-gray-500'>Depth</p>
                                        <p class='font-medium'>" . htmlspecialchars($record['wound_depth'] ?? 'N/A') . "</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Wound Tissue Type -->
                <div class='bg-white p-6 rounded-lg shadow-sm border border-gray-200'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-4'>Wound Tissue Type (%)</h3>
                    <div class='grid grid-cols-2 md:grid-cols-4 gap-4'>
                        <div>
                            <p class='text-sm text-gray-600'>Necrotic Tissue</p>
                            <p class='font-medium'>" . htmlspecialchars($record['necrotic_tissue'] ?? '0') . "%</p>
                        </div>
                        <div>
                            <p class='text-sm text-gray-600'>Slough</p>
                            <p class='font-medium'>" . htmlspecialchars($record['slough'] ?? '0') . "%</p>
                        </div>
                        <div>
                            <p class='text-sm text-gray-600'>Granulation Tissue</p>
                            <p class='font-medium'>" . htmlspecialchars($record['granulation_tissue'] ?? '0') . "%</p>
                        </div>
                        <div>
                            <p class='text-sm text-gray-600'>Epithelial Tissue</p>
                            <p class='font-medium'>" . htmlspecialchars($record['epithelial_tissue'] ?? '0') . "%</p>
                        </div>
                    </div>
                </div>

                <!-- Additional Information -->
                <div class='bg-white p-6 rounded-lg shadow-sm border border-gray-200'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-4'>Additional Information</h3>
                    <div class='grid grid-cols-1 md:grid-cols-2 gap-6'>
                        <div class='space-y-4'>
                            <div>
                                <p class='text-sm text-gray-600'>Exudate Level</p>
                                <p class='font-medium'>" . htmlspecialchars($record['exudate_level'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>Infected Wound</p>
                                <p class='font-medium'>" . htmlspecialchars($record['infected_wound'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>Cleaning Fluid</p>
                                <p class='font-medium'>" . htmlspecialchars($record['cleaning_fluid'] ?? 'N/A') . "</p>
                            </div>
                        </div>
                        <div class='space-y-4'>
                            <div>
                                <p class='text-sm text-gray-600'>Cleaning Material</p>
                                <p class='font-medium'>" . htmlspecialchars($record['cleaning_material'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>Treatment Plan</p>
                                <p class='font-medium'>" . htmlspecialchars($record['treatment_plan'] ?? 'N/A') . "</p>
                            </div>
                            <div>
                                <p class='text-sm text-gray-600'>Cleaned By</p>
                                <p class='font-medium'>" . htmlspecialchars($record['cleaned_by_name'] ?? 'N/A') . "</p>
                            </div>
                        </div>
                    </div>
                </div>";
        
        if (!empty($record['wound_image'])) {
            $html .= "
                <!-- Wound Image -->
                <div class='bg-white p-6 rounded-lg shadow-sm border border-gray-200'>
                    <h3 class='text-lg font-semibold text-gray-800 mb-4'>Wound Image</h3>
                    <div class='flex justify-center'>
                        <img src='../uploads/wound_images/" . htmlspecialchars($record['wound_image']) . "' 
                             alt='Wound Image' 
                             class='max-w-full h-auto rounded-lg shadow-md'>
                    </div>
                </div>";
        }
        
        $html .= "</div>";
        echo $html;
    } else {
        echo "<p class='text-red-500'>No medical record found for the specified patient and date.</p>";
    }
    exit();
}

// Handle medical record deletion
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['patient_id']) && isset($_POST['date'])) {
    $patient_id = $_POST['patient_id'];
    $date = $_POST['date'];
    
    // First, get the image path if it exists
    $stmt = $conn->prepare("SELECT wound_image FROM medical_record WHERE patient_id = ? AND date = ?");
    $stmt->bind_param("is", $patient_id, $date);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    
    // Delete the record from database
    $delete_stmt = $conn->prepare("DELETE FROM medical_record WHERE patient_id = ? AND date = ?");
    $delete_stmt->bind_param("is", $patient_id, $date);
    
    if ($delete_stmt->execute()) {
        // If there was an image, delete it from the server
        if ($row && $row['wound_image']) {
            $image_path = "../uploads/wound_images/" . $row['wound_image'];
            if (file_exists($image_path)) {
                unlink($image_path);
            }
        }
        
        header('Content-Type: application/json');
        echo json_encode(['success' => true, 'message' => 'Medical record deleted successfully']);
    } else {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Error deleting medical record']);
    }
    exit();
}

// Handle adding new medical record
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['ic'])) {
    // Get patient_id from IC number
    $stmt = $conn->prepare("SELECT patient_id FROM patient WHERE ic = ?");
    $stmt->bind_param("s", $_POST['ic']);
    $stmt->execute();
    $result = $stmt->get_result();
    $patient = $result->fetch_assoc();
    
    if (!$patient) {
        header('Content-Type: application/json');
        echo json_encode(['success' => false, 'message' => 'Patient not found']);
        exit();
    }
    
    $patient_id = $patient['patient_id'];
    $doctor_id = $_POST['doctor_id'];
    
    // Handle file upload
    $wound_image = '';
    if (isset($_FILES['wound_image']) && $_FILES['wound_image']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = "../uploads/wound_images/";
        if (!file_exists($upload_dir)) {
            mkdir($upload_dir, 0777, true);
        }
        
        $file_extension = strtolower(pathinfo($_FILES['wound_image']['name'], PATHINFO_EXTENSION));
        $wound_image = uniqid() . '.' . $file_extension;
        $target_path = $upload_dir . $wound_image;
        
        if (!move_uploaded_file($_FILES['wound_image']['tmp_name'], $target_path)) {
            header('Content-Type: application/json');
            echo json_encode(['success' => false, 'message' => 'Error uploading image']);
            exit();
        }
    }
    
    // Insert medical record
    $stmt = $conn->prepare("INSERT INTO medical_record (
        patient_id, doctor_id, date, diabetes_status, wound_type, 
        general_wound_area, specific_wound_area, wound_length, 
        wound_width, wound_depth, necrotic_tissue, slough, 
        granulation_tissue, epithelial_tissue, exudate_level, 
        infected_wound, cleaning_fluid, cleaning_material, 
        treatment_plan, cleaned_by, wound_image
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    
    $stmt->bind_param(
        "iisssssssssssssssssss", 
        $patient_id, $doctor_id, $_POST['date'], $_POST['diabetes_status'],
        $_POST['wound_type'], $_POST['general_wound_area'], $_POST['specific_wound_area'],
        $_POST['wound_length'], $_POST['wound_width'], $_POST['wound_depth'],
        $_POST['necrotic_tissue'], $_POST['slough'], $_POST['granulation_tissue'],
        $_POST['epithelial_tissue'], $_POST['exudate_level'], $_POST['infected_wound'],
        $_POST['cleaning_fluid'], $_POST['cleaning_material'], $_POST['treatment_plan'],
        $_POST['cleaned_by'], $wound_image
    );
    
    if ($stmt->execute()) {
        header('Location: medical_record.php?success=Medical record added successfully');
    } else {
        header('Location: medical_record.php?error=Error adding medical record');
    }
    exit();
}

// Handle doctor assignment (appointment creation)
if (isset($_POST['action']) && $_POST['action'] === 'assign_doctor') {
    $patient_id = $conn->real_escape_string($_POST['patient_id']);
    $doctor_id = $conn->real_escape_string($_POST['doctor_id']);
    $appointment_date = $conn->real_escape_string($_POST['appointment_date']);
    $appointment_time = $conn->real_escape_string($_POST['appointment_time']);
    $status = 'pending'; // Set status to pending by default

    // Check if the appointment already exists
    $check_query = "SELECT appointment_id FROM appointment 
                    WHERE patient_id = ? AND doctor_id = ? AND appointment_date = ? AND appointment_time = ?";
    $check_stmt = $conn->prepare($check_query);
    $check_stmt->bind_param("iiss", $patient_id, $doctor_id, $appointment_date, $appointment_time);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {
        $_SESSION['error_message'] = "An appointment already exists for this patient and doctor at the selected date and time.";
    } else {
        // Insert the new appointment
        $insert_query = "INSERT INTO appointment (patient_id, doctor_id, appointment_date, appointment_time, status) 
                        VALUES (?, ?, ?, ?, ?)";
        $insert_stmt = $conn->prepare($insert_query);
        $insert_stmt->bind_param("iisss", $patient_id, $doctor_id, $appointment_date, $appointment_time, $status);

        if ($insert_stmt->execute()) {
            $_SESSION['success_message'] = "Appointment created successfully.";
        } else {
            $_SESSION['error_message'] = "Error creating appointment: " . $insert_stmt->error;
        }
    }

    header("Location: appointment-management.php");
    exit();
}

// Handle doctor creation (only if action is 'add_doctor')
if (isset($_POST['action']) && $_POST['action'] === 'add_doctor') {
    try {
        // Collect and sanitize form data
        $doctor_registration = trim($_POST['doctor_registration']);
        $doctor_name = trim($_POST['doctor_name']);
        $doctor_nric = trim($_POST['doctor_nric']);
        $doctor_phone = trim($_POST['doctor_phone']);
        $doctor_specialization = trim($_POST['doctor_specialization']);
        $doctor_gender = trim($_POST['doctor_gender']);
        $doctor_address = trim($_POST['doctor_address']);
        $doctor_dob = trim($_POST['doctor_dob']);
        $doctor_password = 'abc123'; // Default password
        $password_hash = password_hash($doctor_password, PASSWORD_DEFAULT);

        // Validate required fields
        $required_fields = [
            'doctor_registration' => 'Registration Number',
            'doctor_name' => 'Doctor Name',
            'doctor_nric' => 'NRIC Number',
            'doctor_phone' => 'Phone Number',
            'doctor_specialization' => 'Specialization',
            'doctor_gender' => 'Gender',
            'doctor_dob' => 'Date of Birth'
        ];

        foreach ($required_fields as $field => $label) {
            if (empty($_POST[$field])) {
                throw new Exception("$label is required");
            }
        }

        // Check if registration number already exists
        $check_sql = "SELECT doctor_id FROM doctor WHERE doctor_id = ?";
        $check_stmt = $conn->prepare($check_sql);
        if (!$check_stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        $check_stmt->bind_param("s", $doctor_registration);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception("A doctor with this registration number already exists");
        }

        // Check if IC number already exists
        $check_sql = "SELECT doctor_id FROM doctor WHERE ic = ?";
        $check_stmt = $conn->prepare($check_sql);
        if (!$check_stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        $check_stmt->bind_param("s", $doctor_nric);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception("A doctor with this IC number already exists");
        }

        // Check if phone number already exists
        $check_sql = "SELECT doctor_id FROM doctor WHERE phone_number = ?";
        $check_stmt = $conn->prepare($check_sql);
        if (!$check_stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        $check_stmt->bind_param("s", $doctor_phone);
        $check_stmt->execute();
        $result = $check_stmt->get_result();

        if ($result->num_rows > 0) {
            throw new Exception("A doctor with this phone number already exists");
        }

        // Prepare the INSERT query
        $sql = "INSERT INTO doctor (doctor_id, doctor_name, specialization, phone_number, password_hash, ic, gender, date_of_birth, address) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)";
        
        $stmt = $conn->prepare($sql);
        if (!$stmt) {
            throw new Exception("Database error: " . $conn->error);
        }
        
        $stmt->bind_param("sssssssss", 
            $doctor_registration,
            $doctor_name, 
            $doctor_specialization, 
            $doctor_phone, 
            $password_hash, 
            $doctor_nric, 
            $doctor_gender, 
            $doctor_dob, 
            $doctor_address
        );

        if ($stmt->execute()) {
            $_SESSION['success_message'] = "New doctor added successfully!";
        } else {
            throw new Exception("Error adding doctor: " . $stmt->error);
        }

    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    } finally {
        if (isset($stmt)) {
            $stmt->close();
        }
        if (isset($check_stmt)) {
            $check_stmt->close();
        }
    }

    header("Location: doctor-management.php");
    exit();
}

// Handle appointment completion
if (isset($_GET['action']) && $_GET['action'] === 'complete_appointment' && isset($_GET['id'])) {
    $appointment_id = $conn->real_escape_string($_GET['id']);
    
    // Update the appointment status to completed
    $update_query = "UPDATE appointment SET status = 'completed' WHERE appointment_id = ?";
    $update_stmt = $conn->prepare($update_query);
    $update_stmt->bind_param("i", $appointment_id);
    
    if ($update_stmt->execute()) {
        $_SESSION['success_message'] = "Appointment marked as completed successfully.";
    } else {
        $_SESSION['error_message'] = "Error completing appointment: " . $update_stmt->error;
    }
    
    header("Location: appointment-management.php");
    exit();
}

// Handle delete operation
if (isset($_GET['delete'])) {
    $doctor_id = $conn->real_escape_string($_GET['delete']);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Delete from patient_doctor table first (due to foreign key constraints)
        $stmt = $conn->prepare("DELETE FROM patient_doctor WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Delete from appointment table
        $stmt = $conn->prepare("DELETE FROM appointment WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Delete from wound_care_plan table
        $stmt = $conn->prepare("DELETE FROM wound_care_plan WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Delete from medical_record table
        $stmt = $conn->prepare("DELETE FROM medical_record WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Finally delete the doctor
        $stmt = $conn->prepare("DELETE FROM doctor WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
        $_SESSION['success_message'] = "Doctor and all related records deleted successfully!";
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error_message'] = "Error deleting doctor: " . $e->getMessage();
    }
    
    // Redirect to prevent form resubmission
    header("Location: doctor-management.php");
    exit();
}
?>
