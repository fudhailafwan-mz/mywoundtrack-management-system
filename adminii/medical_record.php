<?php
  session_start();  // Start the session
  include '../connect.php';
  // Check if the user is an admin (i.e., check if role is set and equals 'administrator')
  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    $_SESSION['error_message'] = "You must be logged in as an administrator to access this page.";
    header("Location: ../pages/login.php");
    exit();
  }

  // Function to sanitize and validate input
  function sanitizeInput($input) {
    return htmlspecialchars(trim($input), ENT_QUOTES, 'UTF-8');
  }

  // Function to validate date format
  function validateDate($date) {
    if (empty($date)) return true;
    return preg_match('/^\d{4}-\d{2}-\d{2}$/', $date);
  }

  // Fetch list of doctors for the dropdown
  $doctors_query = "SELECT doctor_id, doctor_name FROM doctor ORDER BY doctor_name";
  $doctors_result = $conn->query($doctors_query);
  $doctors = [];
  if ($doctors_result) {
    while ($row = $doctors_result->fetch_assoc()) {
      $doctors[] = $row;
    }
  }

  // Handle appointment status update
  if (isset($_POST['complete_appointment']) && isset($_POST['appointment_id'])) {
    try {
      $appointment_id = filter_var($_POST['appointment_id'], FILTER_VALIDATE_INT);
      if ($appointment_id === false) {
        throw new Exception("Invalid appointment ID");
      }

      $update_status = $conn->prepare("UPDATE appointment SET status = 'completed' WHERE appointment_id = ?");
      if (!$update_status) {
        throw new Exception("Prepare failed: " . $conn->error);
      }

      $update_status->bind_param("i", $appointment_id);
      
      if ($update_status->execute()) {
        header("Location: medical_record.php?success=Appointment marked as completed");
        exit();
      } else {
        throw new Exception("Failed to update appointment status");
      }
    } catch (Exception $e) {
      error_log($e->getMessage());
      header("Location: medical_record.php?error=" . urlencode($e->getMessage()));
      exit();
    }
  }
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Patient Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Toastify JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        /* Toastify Customization */
        .toastify {
            background: linear-gradient(to right, #00b09b, #96c93d);
            border-radius: 4px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            padding: 12px 20px;
            color: white;
            font-weight: 500;
            font-size: 14px;
        }
    </style>
</head>

<body class="bg-gray-100 max-h-screen flex-1 md:pl-64 pt-2 px-4">

    <?php include 'navbar.php'; ?>

    <div class="flex-1 sm:px-8 w-full">
    <?php 
      // Display success/error messages
      if (isset($_GET['success'])) {
          echo '<script>
                  Toastify({
                      text: "' . htmlspecialchars($_GET['success']) . '",
                      duration: 3000,
                      gravity: "top",
                      position: "right",
                      backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                  }).showToast();
                </script>';
      }
      if (isset($_GET['error'])) {
          echo '<script>
                  Toastify({
                      text: "' . htmlspecialchars($_GET['error']) . '",
                      duration: 3000,
                      gravity: "top",
                      position: "right",
                      backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                  }).showToast();
                </script>';
      }

      // Set administrator page details header
      $title = "Medical Records Management";
      $navigator = "Administrator";
      $userDetails = ['name' => 'Admin', 'description' => 'Administrator'];
      include '../header.php';
    ?>

            <!-- Search Panel -->
            <div class="flex flex-col w-full rounded bg-white p-6 mb-6 shadow-lg">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                    <h2 class="text-xl font-semibold text-[#2a2185]">Search Panel</h2>
                </div>
                <form method="GET" class="flex flex-col gap-4 mb-4">
                    <div class="flex flex-col sm:flex-row gap-4 w-full">
                        <input type="text" name="searchpatient_id" placeholder="Patient ID"
                            value="<?php echo isset($_GET['searchpatient_id']) ? htmlspecialchars($_GET['searchpatient_id']) : ''; ?>"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="text" name="searchpatient_name" placeholder="Patient Name"
                            value="<?php echo isset($_GET['searchpatient_name']) ? htmlspecialchars($_GET['searchpatient_name']) : ''; ?>"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="text" name="searchpatient_phone" placeholder="Patient's Phone Number"
                            value="<?php echo isset($_GET['searchpatient_phone']) ? htmlspecialchars($_GET['searchpatient_phone']) : ''; ?>"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <input type="date" name="date_from" placeholder="From Date"
                            value="<?php echo isset($_GET['date_from']) ? htmlspecialchars($_GET['date_from']) : ''; ?>"
                            class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 mt-4">
                        <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                            Search
                        </button>
                        <a href="medical_record.php" class="w-full sm:w-auto bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition text-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Patient Table -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                <div class="overflow-x-auto">
                    <div class="h-[450px] overflow-y-auto">
                        <table class="min-w-[800px] w-full border-collapse table-auto">
                            <thead class="bg-blue-800 text-white sticky top-0 z-10 text-sm">
                                <tr>
                                    <th class="px-6 py-3 text-left">Patient ID</th>
                                    <th class="px-6 py-3 text-left">Date</th>
                                    <th class="px-6 py-3 text-left">Patient Name</th>
                                    <th class="px-6 py-3 text-left">IC Number</th>
                                    <th class="px-6 py-3 text-left">Phone Number</th>
                                    <th class="px-6 py-3 text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                                <?php 
                                try {
                                    $searchpatient_id = isset($_GET['searchpatient_id']) ? sanitizeInput($_GET['searchpatient_id']) : '';
                                    $searchpatient_name = isset($_GET['searchpatient_name']) ? sanitizeInput($_GET['searchpatient_name']) : '';
                                    $searchpatient_phone = isset($_GET['searchpatient_phone']) ? sanitizeInput($_GET['searchpatient_phone']) : '';
                                    $date_from = isset($_GET['date_from']) ? sanitizeInput($_GET['date_from']) : '';

                                    // Validate dates
                                    if (!validateDate($date_from)) {
                                        throw new Exception("Invalid date format");
                                    }

                                    $query = "SELECT mr.*, p.patient_name, p.ic, p.phone_number 
                                             FROM medical_record mr 
                                             JOIN patient p ON mr.patient_id = p.patient_id 
                                             WHERE 1=1";
                                    $params = [];
                                    $types = "";

                                    if (!empty($searchpatient_id)) {
                                        $query .= " AND p.patient_id LIKE ?";
                                        $params[] = "%" . $searchpatient_id . "%";
                                        $types .= "s";
                                    }
                                    if (!empty($searchpatient_name)) {
                                        $query .= " AND LOWER(p.patient_name) LIKE LOWER(?)";
                                        $params[] = "%" . $searchpatient_name . "%";
                                        $types .= "s";
                                    }
                                    if (!empty($searchpatient_phone)) {
                                        $query .= " AND p.phone_number LIKE ?";
                                        $params[] = "%" . $searchpatient_phone . "%";
                                        $types .= "s";
                                    }
                                    if (!empty($date_from)) {
                                        $query .= " AND mr.date >= ?";
                                        $params[] = $date_from;
                                        $types .= "s";
                                    }

                                    $query .= " ORDER BY mr.date DESC";

                                    $stmt = $conn->prepare($query);
                                    if (!$stmt) {
                                        throw new Exception("Prepare failed: " . $conn->error);
                                    }

                                    if (!empty($params)) {
                                        $stmt->bind_param($types, ...$params);
                                    }

                                    if (!$stmt->execute()) {
                                        throw new Exception("Execute failed: " . $stmt->error);
                                    }

                                    $result = $stmt->get_result();

                                    if ($result->num_rows > 0) {
                                        while ($row = $result->fetch_assoc()) {
                                            echo "<tr class='hover:bg-gray-50'>";
                                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['patient_id']) . "</td>";
                                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['date']) . "</td>";
                                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['patient_name']) . "</td>";
                                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['ic']) . "</td>";
                                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['phone_number']) . "</td>";
                                            echo "<td class='px-4 py-3 flex flex-col sm:flex-row gap-2'>";
                                            echo "<button onclick=\"showMedicalRecords('" . htmlspecialchars($row['patient_id']) . "', '" . htmlspecialchars($row['date']) . "')\" 
                                                    class='w-full sm:w-auto bg-indigo-500 text-white px-3 py-1 rounded hover:bg-indigo-700 transition text-sm flex items-center'>
                                                    More
                                                    </button>";
                                            echo "<button onclick=\"deleteMedicalRecord('" . htmlspecialchars($row['patient_id']) . "', '" . htmlspecialchars($row['date']) . "')\" 
                                                    class='w-full sm:w-auto bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 transition text-sm flex items-center'>
                                                    <span class='material-symbols-outlined'>delete</span>
                                                    </button>";
                                            echo "</td>";
                                            echo "</tr>";
                                        }
                                    } else {
                                        echo "<tr><td colspan='6' class='px-6 py-4 text-center text-gray-500'>No medical records found.</td></tr>";
                                    }
                                } catch (Exception $e) {
                                    error_log($e->getMessage());
                                    echo "<tr><td colspan='6' class='px-6 py-4 text-center text-red-500'>Error: " . htmlspecialchars($e->getMessage()) . "</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <?php include '../pages/footer.php'; ?>
        </div>
    </div>

    <!-- Add Medical Records Modal -->
    <div id="addMedicalRecordsModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-4xl mx-4 relative overflow-y-auto" style="max-height: 90vh;">
            <h2 class="text-2xl font-semibold mb-6 text-[#2a2185]">ADD MEDICAL RECORDS</h2>
            
            <form action="medical_record_process/add_medical_record.php" method="POST" class="space-y-6" enctype="multipart/form-data">
                <!-- Patient Information Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">PATIENT INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="ic" class="text-gray-700 text-sm font-medium mb-1">IC NUMBER</label>
                            <input type="text" name="ic" placeholder="Enter patient's IC number" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="diabetes_status" class="text-gray-700 text-sm font-medium mb-1">DIABETES STATUS</label>
                            <select name="diabetes_status" required 
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Select</option>
                                <option value="Ada">Ada</option>
                                <option value="Tiada">Tiada</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Wound Information Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="wound_type" class="text-gray-700 text-sm font-medium mb-1">WOUND TYPE</label>
                            <input type="text" name="wound_type" placeholder="Diabetes Ulcer" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="general_wound_area" class="text-gray-700 text-sm font-medium mb-1">GENERAL WOUND AREA</label>
                            <input type="text" name="general_wound_area" placeholder="Right Lower Limb" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="specific_wound_area" class="text-gray-700 text-sm font-medium mb-1">SPECIFIC WOUND AREA</label>
                            <input type="text" name="specific_wound_area" placeholder="Kaki kanan" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="date" class="text-gray-700 text-sm font-medium mb-1">DATE</label>
                            <input type="date" name="date" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Wound Size Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND SIZE (CM)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="flex flex-col">
                            <label for="wound_length" class="text-gray-700 text-sm font-medium mb-1">LENGTH</label>
                            <input type="number" step="0.1" name="wound_length" placeholder="cm" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="flex flex-col">
                            <label for="wound_width" class="text-gray-700 text-sm font-medium mb-1">WIDTH</label>
                            <input type="number" step="0.1" name="wound_width" placeholder="cm" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        <div class="flex flex-col">
                            <label for="wound_depth" class="text-gray-700 text-sm font-medium mb-1">DEPTH</label>
                            <input type="number" step="0.1" name="wound_depth" placeholder="cm" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>
                </div>

                <!-- Wound Tissue Type Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND TISSUE TYPE (%)</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="necrotic_tissue" class="text-gray-700 text-sm font-medium mb-1">NECROTIC TISSUE (BLACK)</label>
                            <div class="flex items-center">
                                <input type="number" min="0" max="100" name="necrotic_tissue" placeholder="0-100" required
                                    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full">
                                <span class="ml-2 text-gray-600">%</span>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <label for="slough" class="text-gray-700 text-sm font-medium mb-1">SLOUGH (YELLOW)</label>
                            <div class="flex items-center">
                                <input type="number" min="0" max="100" name="slough" placeholder="0-100" required
                                    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full">
                                <span class="ml-2 text-gray-600">%</span>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <label for="granulation_tissue" class="text-gray-700 text-sm font-medium mb-1">GRANULATION TISSUE (RED)</label>
                            <div class="flex items-center">
                                <input type="number" min="0" max="100" name="granulation_tissue" placeholder="0-100" required
                                    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full">
                                <span class="ml-2 text-gray-600">%</span>
                            </div>
                        </div>
                        <div class="flex flex-col">
                            <label for="epithelial_tissue" class="text-gray-700 text-sm font-medium mb-1">EPITHELIAL TISSUE (PINK)</label>
                            <div class="flex items-center">
                                <input type="number" min="0" max="100" name="epithelial_tissue" placeholder="0-100" required
                                    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm w-full">
                                <span class="ml-2 text-gray-600">%</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Additional Information Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">ADDITIONAL INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="exudate_level" class="text-gray-700 text-sm font-medium mb-1">EXUDATE LEVEL</label>
                            <select name="exudate_level" required 
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Select Level</option>
                                <option value="none">None</option>
                                <option value="minimal">Minimal</option>
                                <option value="moderate">Moderate</option>
                                <option value="heavy">Heavy</option>
                            </select>
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="infected_wound" class="text-gray-700 text-sm font-medium mb-1">INFECTED WOUND</label>
                            <select name="infected_wound" required 
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Select</option>
                                <option value="no">No</option>
                                <option value="yes">Yes</option>
                            </select>
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="cleaning_fluid" class="text-gray-700 text-sm font-medium mb-1">CLEANING FLUID</label>
                            <input type="text" name="cleaning_fluid" placeholder="Hydrocryn" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="cleaning_material" class="text-gray-700 text-sm font-medium mb-1">CLEANING MATERIAL (DRESSING)</label>
                            <input type="text" name="cleaning_material" placeholder="Debrid gel, Gauze" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="treatment_plan" class="text-gray-700 text-sm font-medium mb-1">TREATMENT PLAN</label>
                            <input type="text" name="treatment_plan" placeholder="Harian, Minoguan, Bulanan" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="cleaned_by" class="text-gray-700 text-sm font-medium mb-1">CLEANED BY</label>
                            <select name="cleaned_by" required 
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Select Doctor</option>
                                <?php foreach ($doctors as $doctor): ?>
                                    <option value="<?php echo htmlspecialchars($doctor['doctor_id']); ?>">
                                        <?php echo htmlspecialchars($doctor['doctor_name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        
                        <div class="flex flex-col">
                            <label for="wound_image" class="text-gray-700 text-sm font-medium mb-1">UPLOAD IMAGE</label>
                            <input type="file" name="wound_image" accept="image/*"
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                    </div>
                </div>
                
                <!-- Form Actions -->
                <div class="flex flex-col sm:flex-row justify-end gap-4 pt-4">
                    <button type="button" onclick="toggleAddModal()" 
                        class="w-full sm:w-auto bg-gray-500 text-white px-6 py-2 rounded-md hover:bg-gray-600 transition text-sm">
                        Cancel
                    </button>
                    <button type="submit" 
                        class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition text-sm">
                        Save Record
                    </button>
                </div>
            </form>

            <button onclick="toggleAddModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
    </div>

    <!-- View Medical Records Modal -->
    <div id="viewMedicalRecordsModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-4xl mx-4 relative overflow-y-auto" style="max-height: 90vh;">
            <h2 class="text-2xl font-semibold mb-6 text-[#2a2185]">MEDICAL RECORD DETAILS</h2>
            
            <div id="medicalRecordDetails" class="space-y-4">
                <!-- Content will be loaded via AJAX -->
            </div>
            
            <div class="flex gap-4 pt-6">
                <button type="button" onclick="toggleViewModal()" class="bg-gray-600 text-white px-4 py-2 w-32 rounded hover:bg-gray-700 transition">Close</button>
            </div>

            <button onclick="toggleViewModal()" class="absolute top-4 right-4 text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
    </div>

    <!-- Delete Error Modal -->
    <div id="deleteErrorModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md mx-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-red-600">Unable to Delete Record</h2>
                <button onclick="toggleDeleteErrorModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <div class="flex items-start mb-4">
                <span class="material-symbols-outlined text-red-500 mr-2 mt-1">error</span>
                <div id="deleteErrorMessage" class="text-gray-700">
                    <!-- Error message will be inserted here -->
                </div>
            </div>
            <div class="flex justify-end">
                <button onclick="toggleDeleteErrorModal()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">Close</button>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md mx-4">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xl font-semibold text-[#2a2185]">Confirm Deletion</h2>
                <button onclick="toggleDeleteConfirmModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <div class="flex items-center mb-4">
                <span class="material-symbols-outlined text-yellow-500 mr-2">warning</span>
                <div class="text-gray-700">
                    Are you sure you want to delete this medical record? This action cannot be undone.
                </div>
            </div>
            <div class="flex justify-end gap-4">
                <button onclick="toggleDeleteConfirmModal()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-700 transition">Cancel</button>
                <button onclick="confirmDelete()" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-700 transition">Delete</button>
            </div>
        </div>
    </div>

    <script>
        // Toggle functions for both modals
        function toggleAddModal() {
            const modal = document.getElementById('addMedicalRecordsModal'); 
            modal.classList.toggle('hidden');
        }

        function toggleViewModal() {
            const modal = document.getElementById('viewMedicalRecordsModal');
            modal.classList.toggle('hidden');
            // Clear the content when closing the modal
            if (modal.classList.contains('hidden')) {
                document.getElementById('medicalRecordDetails').innerHTML = '';
            }
        }

        function toggleDeleteErrorModal() {
            const modal = document.getElementById('deleteErrorModal');
            modal.classList.toggle('hidden');
        }

        function toggleDeleteConfirmModal() {
            const modal = document.getElementById('deleteConfirmModal');
            modal.classList.toggle('hidden');
        }

        let currentPatientId = null;
        let currentDate = null;

        function deleteMedicalRecord(patientId, date) {
            currentPatientId = patientId;
            currentDate = date;
            toggleDeleteConfirmModal();
        }

        function confirmDelete() {
            toggleDeleteConfirmModal();
            fetch('medical_record_process/delete_medical_record.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `patient_id=${encodeURIComponent(currentPatientId)}&date=${encodeURIComponent(currentDate)}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    // Show success message in a more user-friendly way
                    Toastify({
                        text: data.message,
                        duration: 3000,
                        gravity: "top",
                        position: "right",
                        backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                    }).showToast();
                    // Reload after a short delay to show the success message
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    // Show error modal with the user-friendly message
                    document.getElementById('deleteErrorMessage').innerHTML = data.message;
                    toggleDeleteErrorModal();
                }
            })
            .catch(error => {
                // Show error modal with a user-friendly message
                document.getElementById('deleteErrorMessage').innerHTML = 
                    'An unexpected error occurred while trying to delete the record. Please try again or contact support if the problem persists.';
                toggleDeleteErrorModal();
            });
        }

        // Function to fetch and display medical records
        function showMedicalRecords(patientId, date) {
            // Clear previous content and show loading state
            document.getElementById('medicalRecordDetails').innerHTML = '<p class="text-center">Loading...</p>';
            
            // Show the modal
            toggleViewModal();
            
            // Fetch medical records for the specific patient and date
            fetch(`medical_record_process/get_medical_records.php?patient_id=${encodeURIComponent(patientId)}&date=${encodeURIComponent(date)}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Network response was not ok');
                    }
                    return response.text();
                })
                .then(data => {
                    document.getElementById('medicalRecordDetails').innerHTML = data;
                })
                .catch(error => {
                    document.getElementById('medicalRecordDetails').innerHTML = `<p class="text-red-500">Error loading records: ${error}</p>`;
                });
        }
    </script>

    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>