<?php
  session_start();  // Start the session
  include '../connect.php';
  // Check if the user is an admin (i.e., check if role is set and equals 'administrator')
  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    // If not an admin, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as an administrator to access this page.";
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

      $title = "Wound Treatment Plan Management";
$navigator = "Wound Treatment Plan";
$userDetails = ['name' => 'Admin', 'description' => 'Administrator'];
include '../header.php';
    ?>

            <!-- Search Panel -->
            <div class="flex flex-col w-full rounded bg-white p-6 mb-6 shadow-lg">
                <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
                    <h2 class="text-xl font-semibold text-[#2a2185]">Search Panel</h2>
                </div>
                <form method="GET" class="flex flex-col gap-4 mb-4">
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 w-full">
                        <div>
                            <input type="text" name="search_plan_id" placeholder="Medical Plan ID"
                                value="<?php echo isset($_GET['search_plan_id']) ? htmlspecialchars($_GET['search_plan_id']) : ''; ?>"
                                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <input type="text" name="search_record_id" placeholder="Medical Record ID"
                                value="<?php echo isset($_GET['search_record_id']) ? htmlspecialchars($_GET['search_record_id']) : ''; ?>"
                                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <input type="text" name="search_doctor" placeholder="Doctor Name"
                                value="<?php echo isset($_GET['search_doctor']) ? htmlspecialchars($_GET['search_doctor']) : ''; ?>"
                                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                        <div>
                            <input type="text" name="search_patient" placeholder="Patient Name"
                                value="<?php echo isset($_GET['search_patient']) ? htmlspecialchars($_GET['search_patient']) : ''; ?>"
                                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
                        </div>
                    </div>
                    <div class="flex flex-col sm:flex-row gap-4 mt-4">
                        <button type="submit" class="w-full sm:w-auto bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                            Search
                        </button>
                        <a href="medical_plan.php" class="w-full sm:w-auto bg-gray-600 text-white px-6 py-2 rounded-md hover:bg-gray-700 transition text-center">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            <!-- Patient's Medical Plan Table -->
            <div class="bg-white p-6 rounded-lg shadow-md mb-6">
                <div class="overflow-x-auto">
                    <div class="h-[450px] overflow-y-auto">
                        <table class="min-w-[800px] w-full border-collapse table-auto">
                            <thead class="bg-blue-800 text-white sticky top-0 z-10 text-sm">
                                <tr>
                                  <th class="px-6 py-3 text-left">Medical Plan ID</th>
                                  <th class="px-6 py-3 text-left">Medical Record ID</th>
                                  <th class="px-6 py-3 text-left">Doctor Name</th>
                                  <th class="px-6 py-3 text-left">Patient Name</th>
                                  <th class="px-6 py-3 text-left">Action</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200 text-sm">
                                <?php 
                                $search_plan_id = isset($_GET['search_plan_id']) ? $_GET['search_plan_id'] : '';
                                $search_record_id = isset($_GET['search_record_id']) ? $_GET['search_record_id'] : '';
                                $search_doctor = isset($_GET['search_doctor']) ? $_GET['search_doctor'] : '';
                                $search_patient = isset($_GET['search_patient']) ? $_GET['search_patient'] : '';

                                $query = "
                                SELECT 
                                    wcp.*,
                                    d.doctor_name,
                                    p.patient_name,
                                    p.patient_id,
                                    mr.date,
                                    mr.id
                                FROM wound_care_plan wcp
                                JOIN doctor d ON wcp.doctor_id = d.doctor_id
                                JOIN patient p ON wcp.patient_id = p.patient_id
                                LEFT JOIN medical_record mr ON wcp.record_id = mr.id
                                ";

                                $params = [];
                                $types = "";

                                // Add search conditions
                                $whereConditions = [];
                                if (!empty($search_plan_id)) {
                                    $whereConditions[] = "wcp.plan_id LIKE ?";
                                    $params[] = "%$search_plan_id%";
                                    $types .= "s";
                                }
                                if (!empty($search_record_id)) {
                                    $whereConditions[] = "wcp.record_id LIKE ?";
                                    $params[] = "%$search_record_id%";
                                    $types .= "s";
                                }
                                if (!empty($search_doctor)) {
                                    $whereConditions[] = "LOWER(d.doctor_name) LIKE LOWER(?)";
                                    $params[] = "%$search_doctor%";
                                    $types .= "s";
                                }
                                if (!empty($search_patient)) {
                                    $whereConditions[] = "LOWER(p.patient_name) LIKE LOWER(?)";
                                    $params[] = "%$search_patient%";
                                    $types .= "s";
                                }

                                if (!empty($whereConditions)) {
                                    $query .= " WHERE " . implode(" AND ", $whereConditions);
                                }

                                $query .= " ORDER BY mr.date DESC";

                                $stmt = $conn->prepare($query);
                                if (!empty($params)) {
                                    $stmt->bind_param($types, ...$params);
                                }
                                $stmt->execute();
                                $result = $stmt->get_result();

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        echo "<tr class='hover:bg-gray-50'>";
                                        echo "<td class='px-6 py-3'>" . htmlspecialchars($row['plan_id']) . "</td>";
                                        echo "<td class='px-6 py-3'>" . htmlspecialchars($row['record_id']) . "</td>";
                                        echo "<td class='px-6 py-3'>" . htmlspecialchars($row['doctor_name']) . "</td>";
                                        echo "<td class='px-6 py-3'>" . htmlspecialchars($row['patient_name']) . "</td>";
                                        echo "<td class='px-4 py-3 flex flex-col sm:flex-row gap-2'>";
                                        echo "<button onclick=\"openWoundAssessmentModal(" . htmlspecialchars(json_encode($row)) . ")\"
                                                class='w-full sm:w-auto bg-indigo-500 text-white px-3 py-1 rounded hover:bg-indigo-700 transition text-sm flex items-center'>
                                                More
                                              </button>";
                                        echo "<button onclick=\"deleteMedicalPlan(" . htmlspecialchars($row['plan_id']) . ", " . htmlspecialchars($row['record_id']) . ")\" 
                                                class='w-full sm:w-auto bg-red-500 text-white px-3 py-1 rounded hover:bg-red-700 transition text-sm flex items-center'>
                                                <span class='material-symbols-outlined'>delete</span>
                                                </button>";
                                        echo "</td>";
                                        echo "</tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='px-6 py-4 text-center text-gray-500'>No medical plans found.</td></tr>";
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


    <!-- Modal View Plan -->
    <div id="woundAssessmentModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50 p-4">
      <div class="bg-white rounded-lg w-full max-w-4xl max-h-[90vh] overflow-y-auto">
        <div class="sticky top-0 bg-white border-b border-gray-200 p-4 flex justify-between items-center">
          <h2 class="text-xl font-semibold text-[#2a2185]">Wound Assessment Details</h2>
          <button onclick="closeWoundAssessmentModal()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
        </div>
        <div id="woundAssessmentContent" class="p-6">
          <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Basic Information -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Basic Information</h3>
              <div class="grid grid-cols-1 gap-4" id="basicInfo"></div>
            </div>

            <!-- Cleansing Solution -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Cleansing Solution</h3>
              <div class="grid grid-cols-1 gap-4" id="cleansingSolution"></div>
            </div>

            <!-- Primary Dressing -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Primary Dressing</h3>
              <div class="grid grid-cols-1 gap-4" id="primaryDressing"></div>
            </div>

            <!-- Secondary Dressing -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Secondary Dressing</h3>
              <div class="grid grid-cols-1 gap-4" id="secondaryDressing"></div>
            </div>

            <!-- Skin Protection -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Skin Protection</h3>
              <div class="grid grid-cols-1 gap-4" id="skinProtection"></div>
            </div>

            <!-- Compression Bandage -->
            <div class="bg-gray-50 p-3 rounded-lg h-fit">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Compression Bandage</h3>
              <div class="grid grid-cols-1 gap-2" id="compressionBandage"></div>
            </div>

            <!-- Patient Education -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Patient Education</h3>
              <div class="grid grid-cols-1 gap-4" id="patientEducation"></div>
            </div>

            <!-- Referals -->
            <div class="bg-gray-50 p-4 rounded-lg">
              <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Referals</h3>
              <div class="grid grid-cols-1 gap-4" id="Referals"></div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Wound Care Plan Form Modal -->
    <div id="woundCarePlanFormModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 hidden z-50 p-4">
        <div class="bg-white rounded-lg w-full max-w-4xl max-h-[90vh] overflow-y-auto">
            <div class="sticky top-0 bg-white border-b border-gray-200 p-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-[#2a2185]">New Wound Care Plan</h2>
                <button onclick="closeWoundCarePlanForm()" class="text-gray-500 hover:text-gray-700 text-2xl">&times;</button>
            </div>
            <form id="woundCarePlanForm" class="p-6">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Patient Information -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Patient Information</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Patient IC Number</label>
                                <input type="text" name="ic" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" placeholder="Enter patient IC number" onchange="fetchPatientDates(this.value)">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Select Medical Record Date</label>
                                <select name="record_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="recordDateSelect">
                                    <option value="">Select a date</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Assign Doctor</label>
                                <select name="doctor_id" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500" id="doctorSelect">
                                    <option value="">Select a doctor</option>
                                    <?php
                                    // Fetch all doctors
                                    $doctor_query = "SELECT doctor_id, doctor_name FROM doctor ORDER BY doctor_name ASC";
                                    $doctor_result = $conn->query($doctor_query);
                                    while ($doctor = $doctor_result->fetch_assoc()) {
                                        echo '<option value="' . htmlspecialchars($doctor['doctor_id']) . '">' . 
                                             htmlspecialchars($doctor['doctor_name']) . '</option>';
                                    }
                                    ?>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Cleansing Solution -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Cleansing Solution</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="superoxidise_solution" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Superoxidise Solution</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="water_for_irrigation" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Water for Irrigation</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="phmb" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">PHMB</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="polydone_iodine" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Polydone Iodine</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="octenidine_dihydrochloride" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Octenidine Dihydrochloride</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="other_cleansing" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Other Cleansing</label>
                            </div>
                        </div>
                    </div>

                    <!-- Primary Dressing -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Primary Dressing</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="hydrogel" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Hydrogel</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="collagen" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Collagen</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="anti_microbial_gel" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Anti-microbial Gel</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="polymeric_membrane_dressing" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Polymeric Membrane Dressing</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="alginate_gel" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Alginate Gel</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="foam_primary" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Foam Primary</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="other_primary" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Other Primary</label>
                            </div>
                        </div>
                    </div>

                    <!-- Secondary Dressing -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Secondary Dressing</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="tulle_dressing" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Tulle Dressing</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="film_dressing" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Film Dressing</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="alginate" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Alginate</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="polymeric_membrane" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Polymeric Membrane</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="foam_secondry" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Foam Secondary</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="gauze_gamgee" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Gauze/Gamgee</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="other_secondry" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Other Secondary</label>
                            </div>
                        </div>
                    </div>

                    <!-- Skin Protection -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Skin Protection</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="aqueous_cream" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Aqueous Cream</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="zinc_oxide" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Zinc Oxide</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="collagen_lotion" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Collagen Lotion</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="barrier_spray_cream" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Barrier Spray/Cream</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="other_skin_protection" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Other Skin Protection</label>
                            </div>
                        </div>
                    </div>

                    <!-- Patient Education -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Patient Education</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="personal_hygiene" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Personal Hygiene</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="turning_and_positioning" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Turning and Positioning</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="sign_of_wound_infection" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Sign of Wound Infection</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="wound_site_advice" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Wound Site Advice</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="nutritional" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Nutritional</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="other_patient_education" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Other Patient Education</label>
                            </div>
                        </div>
                    </div>

                    <!-- Referrals -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Referrals</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="dietitian" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Dietitian</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="rehabilitation_staff" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Rehabilitation Staff</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="social_work_education" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Social Work Education</label>
                            </div>
                            <div class="flex items-center">
                                <input type="checkbox" name="hospital_pharmacist" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Hospital Pharmacist</label>
                            </div>
                        </div>
                    </div>

                    <!-- Compression Bandage -->
                    <div class="bg-gray-50 p-4 rounded-lg">
                        <h3 class="text-lg font-semibold text-[#2a2185] mb-4">Compression Bandage</h3>
                        <div class="grid grid-cols-1 gap-4">
                            <div class="flex items-center">
                                <input type="checkbox" name="compression_bandage" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-gray-300 rounded">
                                <label class="ml-2 block text-sm text-gray-700">Compression Bandage</label>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button type="button" onclick="closeWoundCarePlanForm()" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
                        Cancel
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
                        Save Plan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
function openWoundAssessmentModal(data) {
    const modal = document.getElementById("woundAssessmentModal");
    const content = document.getElementById("woundAssessmentContent");

    // Map of field keys to human-readable titles
    const fieldTitles = {
        plan_id: "Plan ID",
        record_id: "Medical Record ID",
        doctor_name: "Doctor's Name",
        patient_name: "Patient's Name",
        date: "Date",
        id: "Internal ID",
        superoxidise_solution: "Superoxidise Solution",
        water_for_irrigation: "Water for Irrigation",
        phmb: "PHMB",
        polydone_iodine: "Polydone Iodine",
        octenidine_dihydrochloride: "Octenidine Dihydrochloride",
        other_cleansing: "Other Cleansing Agent",
        hydrogel: "Hydrogel",
        collagen: "Collagen",
        anti_microbial_gel: "Antimicrobial Gel",
        polymeric_membrane_dressing: "Polymeric Membrane Dressing",
        alginate_gel: "Alginate Gel",
        foam_primary: "Primary Foam Dressing",
        other_primary: "Other Primary Dressing",
        tulle_dressing: "Tulle Dressing",
        film_dressing: "Film Dressing",
        alginate: "Alginate",
        polymeric_membrane: "Polymeric Membrane",
        foam_secondry: "Secondary Foam Dressing",
        gauze_gamgee: "Gauze/Gamgee",
        other_secondry: "Other Secondary Dressing",
        aqueous_cream: "Aqueous Cream",
        zinc_oxide: "Zinc Oxide",
        collagen_lotion: "Collagen Lotion",
        barrier_spray_cream: "Barrier Spray/Cream",
        other_skin_protection: "Other Skin Protection",
        compression_bandage: "Compression Bandage",
        personal_hygiene: "Personal Hygiene",
        turning_and_positioning: "Turning and Positioning",
        sign_of_wound_infection: "Signs of Wound Infection",
        wound_site_advice: "Wound Site Advice",
        nutritional: "Nutritional Advice",
        other_patient_education: "Other Patient Education",
        dietitian: "Dietitian Involvement",
        rehabilitation_staff: "Rehabilitation Staff",
        social_work_education: "Social Work Education",
        hospital_pharmacist: "Hospital Pharmacist"
    };

    // Group fields by category
    const categories = {
        basicInfo: ['plan_id', 'record_id', 'doctor_name', 'patient_name', 'date', 'id'],
        cleansingSolution: ['superoxidise_solution', 'water_for_irrigation', 'phmb', 'polydone_iodine', 'octenidine_dihydrochloride', 'other_cleansing'],
        primaryDressing: ['hydrogel', 'collagen', 'anti_microbial_gel', 'polymeric_membrane_dressing', 'alginate_gel', 'foam_primary', 'other_primary'],
        secondaryDressing: ['tulle_dressing', 'film_dressing', 'alginate', 'polymeric_membrane', 'foam_secondry', 'gauze_gamgee', 'other_secondry'],
        skinProtection: ['aqueous_cream', 'zinc_oxide', 'collagen_lotion', 'barrier_spray_cream', 'other_skin_protection'],
        compressionBandage: ['compression_bandage'],
        patientEducation: ['personal_hygiene', 'turning_and_positioning', 'sign_of_wound_infection', 'wound_site_advice', 'nutritional', 'other_patient_education'],
        Referals: ['dietitian', 'rehabilitation_staff', 'social_work_education', 'hospital_pharmacist']
    };

    // Create fields for each category
    for (const [category, fields] of Object.entries(categories)) {
        const container = document.getElementById(category);
        if (container) {
            container.innerHTML = '';

            fields.forEach(field => {
                if (data.hasOwnProperty(field)) {
                    const fieldDiv = document.createElement('div');
                    fieldDiv.className = 'flex flex-col';
                    
                    const label = document.createElement('label');
                    label.className = 'text-sm font-medium text-gray-700 mb-1';
                    label.textContent = fieldTitles[field];
                    
                    const value = document.createElement('div');
                    value.className = 'text-gray-900 bg-white p-2 rounded border border-gray-200';
                    value.textContent = data[field] !== null && data[field] !== "" ? data[field] : "-";
                    
                    fieldDiv.appendChild(label);
                    fieldDiv.appendChild(value);
                    container.appendChild(fieldDiv);
                }
            });
        }
    }

    modal.classList.remove("hidden");
}

function closeWoundAssessmentModal() {
    document.getElementById("woundAssessmentModal").classList.add("hidden");
}

function openWoundCarePlanForm() {
    document.getElementById("woundCarePlanFormModal").classList.remove("hidden");
}

function closeWoundCarePlanForm() {
    document.getElementById("woundCarePlanFormModal").classList.add("hidden");
}

function fetchPatientDates(ic) {
    if (!ic) return;
    
    fetch('medical_plan_process/get_patient_dates.php?ic=' + encodeURIComponent(ic), {
        credentials: 'same-origin'  // This ensures cookies (including session) are sent with the request
    })
        .then(response => response.json())
        .then(data => {
            const select = document.getElementById('recordDateSelect');
            select.innerHTML = '<option value="">Select a date</option>';
            
            if (data.success && data.dates.length > 0) {
                data.dates.forEach(date => {
                    const option = document.createElement('option');
                    option.value = date.record_id;
                    option.textContent = date.date;
                    select.appendChild(option);
                });
            } else {
                const option = document.createElement('option');
                option.value = '';
                option.textContent = 'No medical records found';
                select.appendChild(option);
            }
        })
        .catch(error => {
            console.error('Error fetching dates:', error);
            Toastify({
                text: "Error fetching medical record dates",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
            }).showToast();
        });
}

// Update the form submission to include the selected record_id
document.getElementById('woundCarePlanForm').addEventListener('submit', function(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    const recordDateSelect = document.getElementById('recordDateSelect');
    const doctorSelect = document.getElementById('doctorSelect');
    
    // Validate doctor selection
    if (!doctorSelect.value) {
        Toastify({
            text: "Please select a doctor",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
        }).showToast();
        return;
    }

    // Add the selected record_id to the form data
    if (recordDateSelect.value) {
        formData.append('record_id', recordDateSelect.value);
    }

    // Submit the form data
    fetch('medical_plan_process/set_medical_plan.php', {
        method: 'POST',
        body: formData,
        credentials: 'same-origin'
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toastify({
                text: "Wound Care Plan created successfully! The plan has been assigned to the selected doctor.",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                className: "toastify-success"
            }).showToast();
            closeWoundCarePlanForm();
            location.reload(); // Refresh the page to show the new plan
        } else {
            Toastify({
                text: data.message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                className: "toastify-error"
            }).showToast();
        }
    })
    .catch(error => {
        console.error('Error:', error);
        Toastify({
            text: "Error submitting form",
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
        }).showToast();
    });
});

// Delete confirmation modal functions
let currentDeleteData = null;

function toggleDeleteModal() {
    const modal = document.getElementById('deleteConfirmationModal');
    modal.classList.toggle('hidden');
    if (modal.classList.contains('hidden')) {
        currentDeleteData = null;
    }
}

function deleteMedicalPlan(planId, recordId) {
    currentDeleteData = { planId, recordId };
    toggleDeleteModal();
}

function confirmDelete() {
    if (!currentDeleteData) return;

    fetch('medical_plan_process/delete_medical_plan.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: `plan_id=${currentDeleteData.planId}&record_id=${currentDeleteData.recordId}`
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            Toastify({
                text: "Medical plan deleted successfully",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
            }).showToast();
            setTimeout(() => {
                window.location.reload();
            }, 1000);
        } else {
            Toastify({
                text: "Error: " + data.message,
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
            }).showToast();
        }
    })
    .catch(error => {
        Toastify({
            text: "Error deleting medical plan: " + error,
            duration: 3000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
        }).showToast();
    })
    .finally(() => {
        toggleDeleteModal();
    });
}
    </script>

    <!-- Delete Confirmation Modal -->
    <div id="deleteConfirmationModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
        <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md mx-4">
            <h2 class="text-2xl font-semibold mb-4 text-[#2a2185]">Confirm Delete</h2>
            <p class="text-gray-600 mb-6">Are you sure you want to delete this medical plan? This action cannot be undone.</p>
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

    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>