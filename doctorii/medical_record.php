

<?php
  session_start();  // Start the session
  include '../connect.php';
  // Check if the user is an admin (i.e., check if role is set and equals 'administrator')
  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    // If not an admin, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as an doctor to access this page.";
    header("Location: ../pages/login.php");
    exit();
  }

  // Handle appointment status update
  if (isset($_POST['complete_appointment']) && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];
    $update_status = $conn->prepare("UPDATE appointment SET status = 'completed' WHERE appointment_id = ?");
    $update_status->bind_param("i", $appointment_id);
    
    if ($update_status->execute()) {
      header("Location: medical_record.php?success=Appointment marked as completed");
      exit();
    } else {
      header("Location: medical_record.php?error=Failed to update appointment status");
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

      // Actually get the doctor's name
      $stmt = $conn->prepare("SELECT doctor_name FROM doctor WHERE doctor_id = ?");
      $stmt->bind_param("i", $_SESSION['user_id']);
      $stmt->execute();
      $result = $stmt->get_result();
      
      if ($row = $result->fetch_assoc()) {
          $doctorName = $row['doctor_name'];
      } else {
          $doctorName = "Unknown doctor"; // fallback
      }
      
      // Set the page details
      $title = "Medical Records Management";
      $navigator = "doctors";
      $userDetails = [
          'name' => $doctorName,
          'description' => 'doctor'
      ];
      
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
                <button onClick="toggleAddModal()" class="bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out mb-3">
                    Set Medical Record
                </button>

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
                                $searchpatient_id = isset($_GET['searchpatient_id']) ? $_GET['searchpatient_id'] : '';
                                $searchpatient_name = isset($_GET['searchpatient_name']) ? $_GET['searchpatient_name'] : '';
                                $searchpatient_phone = isset($_GET['searchpatient_phone']) ? $_GET['searchpatient_phone'] : '';
                                $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';

                                $query = "SELECT mr.*, p.patient_name, p.ic, p.phone_number 
                                         FROM medical_record mr 
                                         JOIN patient p ON mr.patient_id = p.patient_id 
                                         WHERE mr.doctor_id = ?";
                                $params = [];
                                $types = "";

                                if (!empty($searchpatient_id)) {
                                    $query .= " AND p.patient_id LIKE ?";
                                    $params[] = "%$searchpatient_id%";
                                    $types .= "s";
                                }
                                if (!empty($searchpatient_name)) {
                                    $query .= " AND LOWER(p.patient_name) LIKE LOWER(?)";
                                    $params[] = "%$searchpatient_name%";
                                    $types .= "s";
                                }
                                if (!empty($searchpatient_phone)) {
                                    $query .= " AND p.phone_number LIKE ?";
                                    $params[] = "%$searchpatient_phone%";
                                    $types .= "s";
                                }
                                if (!empty($date_from)) {
                                    $query .= " AND mr.date >= ?";
                                    $params[] = $date_from;
                                    $types .= "s";
                                }

                                $query .= " ORDER BY mr.date DESC";

                                $stmt = $conn->prepare($query);
                                $params = array_merge([$_SESSION['user_id']], $params);
                                $types = "i" . $types;
                                $stmt->bind_param($types, ...$params);
                                $stmt->execute();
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
                                        echo "<button onclick=\"showMedicalRecords('" . $row['patient_id'] . "', '" . $row['date'] . "', '" . $row['id'] . "')\" 
                                                class='w-full sm:w-auto bg-indigo-500 text-white px-3 py-1 rounded hover:bg-indigo-700 transition text-sm flex items-center'>
                                                More
                                                </button>";
                                        echo "<button onclick=\"deleteMedicalRecord('" . $row['patient_id'] . "', '" . $row['date'] . "', '" . $row['id'] . "')\" 
                                                class='w-full sm:w-auto bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 transition text-sm flex items-center'>
                                                <span class='material-symbols-outlined'>delete</span>
                                                </button>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='6' class='px-6 py-4 text-center text-gray-500'>No medical records found.</td></tr>";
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
            
            <form action="medical_records_process.php" method="POST" class="space-y-6" enctype="multipart/form-data">
                <!-- Patient Information Section -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">PATIENT INFORMATION</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="flex flex-col">
                            <label for="ic" class="text-gray-700 text-sm font-medium mb-1">IC NUMBER</label>
                            <input type="text" name="ic" placeholder="Enter patient's IC number" required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                        </div>
                        
                        <!-- Add hidden input for doctor_id -->
                        <input type="hidden" name="doctor_id" value="<?php echo $_SESSION['user_id']; ?>">
                        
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
                            <label for="exudate_dry" class="text-gray-700 text-sm font-medium mb-1">EXUDATE (DRY)</label>
                            <input 
                                type="text" 
                                id="exudate_dry" 
                                name="ExudateDRY"  
                                placeholder="E.g., None, Light, Moderate, Heavy" 
                                required
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm"
                                value="<?php echo isset($existingValue) ? htmlspecialchars($existingValue) : ''; ?>"
                            >
                        </div>


                        <div class="flex flex-col">
                            <label for="exudate_level" class="text-gray-700 text-sm font-medium mb-1">EXUDATE LEVEL (WET)</label>
                            <select name="exudate_level" required 
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                                <option value="">Select Level</option>
                                <option value="none">None</option>
                                <option value="minimal">Minimal</option>
                                <option value="moderate">Moderate</option>
                                <option value="heavy">Heavy</option>
                            </select>
                        </div>

                        <!-- Wound Edges Section -->
                        <div class="flex flex-col">
                            <label class="text-gray-700 text-sm font-medium mb-1">WOUND EDGES</label>
                            <div class="space-y-2 mt-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="wound_edge_healthy" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Healthy</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="wound_edge_dehydration" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Dehydration</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="wound_edge_rolled" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Rolled Edges</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="wound_edge_maceration" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Maceration</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="wound_edge_undermining" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Undermining</span>
                                </label>
                            </div>
                        </div>

                        <!-- Periwound Sign Section -->
                        <div class="flex flex-col mt-4">
                            <label class="text-gray-700 text-sm font-medium mb-1">PERIWOUND SIGN</label>
                            <div class="space-y-2">
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_healthy" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Healthy</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_maceration" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Maceration</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_excoriation" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Excoriation</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_dry" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Dry</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_hyperkeratosis" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Hyperkeratosis</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_callus" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Callus</span>
                                </label>
                                <label class="flex items-center">
                                    <input type="checkbox" name="periwound_eczema" value="1" class="h-4 w-4 text-blue-600">
                                    <span class="ml-2">Eczema</span>
                                </label>
                            </div>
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
                            <label for="cleaning_solution" class="text-gray-700 text-sm font-medium mb-1">DRESSING SOLUTION</label>
                            <input type="text" name="cleaning_solution" placeholder="Hydrocryn" required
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
                            <input type="text" name="cleaned_by" value="<?php echo htmlspecialchars($doctorName); ?>" readonly
                                class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm bg-gray-100">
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

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmationModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md mx-4">
            <h2 class="text-2xl font-semibold mb-4 text-[#2a2185]">Confirm Delete</h2>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this medical record? This action cannot be undone.</p>
            <div class="flex justify-end gap-4">
                <button onclick="toggleDeleteModal()" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button onclick="confirmDelete()" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600 transition">
                    Delete
                </button>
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

        // Function to fetch and display medical records
        function showMedicalRecords(patientId, date, recordId) {
            // Clear previous content and show loading state
            document.getElementById('medicalRecordDetails').innerHTML = '<p class="text-center">Loading...</p>';
            
            // Show the modal
            toggleViewModal();
            
            // Fetch medical records for the specific patient and date
            fetch(`medical_record_process/get_medical_records.php?patient_id=${patientId}&date=${date}&record_id=${recordId}`)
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

        // Delete confirmation modal functions
        let currentDeleteData = null;

        function toggleDeleteModal() {
            const modal = document.getElementById('deleteConfirmationModal');
            modal.classList.toggle('hidden');
            if (modal.classList.contains('hidden')) {
                currentDeleteData = null;
            }
        }

        function deleteMedicalRecord(patientId, date, recordId) {
            currentDeleteData = { patientId, date, recordId };
            toggleDeleteModal();
        }

        function confirmDelete() {
            if (!currentDeleteData) return;

            fetch('medical_record_process/delete_medical_record.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                },
                body: `patient_id=${currentDeleteData.patientId}&date=${currentDeleteData.date}&record_id=${currentDeleteData.recordId}`
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    window.location.reload();
                } else {
                    alert('Error deleting medical record: ' + data.message);
                }
            })
            .catch(error => {
                alert('Error deleting medical record: ' + error);
            })
            .finally(() => {
                toggleDeleteModal();
            });
        }
    </script>

    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
