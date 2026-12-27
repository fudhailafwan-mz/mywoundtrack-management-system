<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
  $_SESSION['error_message'] = "You must be logged in as an doctor to access this page.";
  header("Location: ../pages/login.php");
  exit();
}
include '../connect.php';

// Function to get status color
function getStatusColor($status)
{
  switch (strtolower(trim($status))) {
    case 'pending':
      return 'bg-yellow-100 text-yellow-800';
    case 'completed':
      return 'bg-green-100 text-green-800';
    default:
      return 'bg-gray-100 text-gray-800';
  }
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Patient First Time Visit</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
  </style>
</head>

<body class="bg-gray-100 max-h-screen flex-1 md:pl-64 pt-2 px-4">
  <?php include 'navbar.php'; ?>
  <div class="flex-1 sm:px-8 w-full">
    <?php
    $stmt = $conn->prepare("SELECT doctor_name FROM doctor WHERE doctor_id = ?");
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
      $doctorName = $row['doctor_name'];
    } else {
      $doctorName = "Unknown Doctor";
    }
    $title = "Wound Assessment Management";
    $navigator = "Doctor";
    $userDetails = [
      'name' => $doctorName,
      'description' => 'Doctor'
    ];
    include '../header.php';
    ?>

    <!-- Search Panel -->
    <div class="flex flex-col w-full rounded bg-white p-6 mb-6 shadow-lg">
      <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-semibold text-[#2a2185]">Panel Carian</h2>
      </div>
      <form method="GET" class="flex flex-col gap-4 mb-4">
        <div class="flex flex-col sm:flex-row gap-4 w-full">
          <input type="text" name="searchpatient_name" placeholder="Patient Name" value="<?php echo isset($_GET['searchpatient_name']) ? htmlspecialchars($_GET['searchpatient_name']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <input type="text" name="searchpatient_ic" placeholder="Patient NRIC" value="<?php echo isset($_GET['searchpatient_ic']) ? htmlspecialchars($_GET['searchpatient_ic']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <input type="text" name="searchpatient_phone" placeholder="Patient Phone Number" value="<?php echo isset($_GET['searchpatient_phone']) ? htmlspecialchars($_GET['searchpatient_phone']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="flex flex-col sm:flex-row gap-4 mt-4">
          <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md">
            Search
          </button>
          <a href="patient_visit.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Patient First Time Visit Table -->
    <div class="bg-white p-6 rounded-lg shadow-md mb-6">
      <div class="sticky top-0 z-30 bg-white py-2">
        <button onClick="toggleVisitModal()" class="bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out">
          New Assessment
        </button>
      </div>
      <div class="overflow-x-auto">
        <div class="h-[400px] overflow-y-auto">
          <table class="min-w-full border-collapse table-auto">
            <thead class="bg-blue-800 text-white sticky top-0 z-10 text-sm">
              <tr>
                <th class="w-1/6 px-4 py-3 text-center text-white">Patient ID</th>
                <th class="w-1/6 px-4 py-3 text-center text-white">Name</th>
                <th class="w-1/6 px-4 py-3 text-center text-white">Phone Number</th>
                <th class="w-1/6 px-4 py-3 text-center text-white">NRIC Number</th>
                <th class="w-1/6 px-4 py-3 text-center text-white">Status</th>
                <th class="w-1/6 px-4 py-3 text-center text-white">Action</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200 text-sm">
              <?php
              $searchpatient_ic = isset($_GET['searchpatient_ic']) ? $_GET['searchpatient_ic'] : '';
              $searchpatient_name = isset($_GET['searchpatient_name']) ? $_GET['searchpatient_name'] : '';
              $searchpatient_phone = isset($_GET['searchpatient_phone']) ? $_GET['searchpatient_phone'] : '';
              $query = "SELECT * FROM patient WHERE 1=1";
              $params = [];
              $types = "";
              if (!empty($searchpatient_ic)) {
                $query .= " AND ic LIKE ?";
                $params[] = "%$searchpatient_ic%";
                $types .= "s";
              }
              if (!empty($searchpatient_name)) {
                $query .= " AND patient_name LIKE ?";
                $params[] = "%$searchpatient_name%";
                $types .= "s";
              }
              if (!empty($searchpatient_phone)) {
                $query .= " AND phone_number LIKE ?";
                $params[] = "%$searchpatient_phone%";
                $types .= "s";
              }
              $stmt = $conn->prepare($query);
              if ($params) {
                $stmt->bind_param($types, ...$params);
              }
              $stmt->execute();
              $result = $stmt->get_result();
              if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                  echo "<tr class='hover:bg-gray-50'>";
                  echo "<td class='w-1/6 px-4 py-3 text-center text-black'>" . htmlspecialchars($row['patient_id']) . "</td>";
                  echo "<td class='w-1/6 px-4 py-3 text-center text-black'>" . htmlspecialchars($row['patient_name']) . "</td>";
                  echo "<td class='w-1/6 px-4 py-3 text-center text-black'>" . htmlspecialchars($row['phone_number']) . "</td>";
                  echo "<td class='w-1/6 px-4 py-3 text-center text-black'>" . htmlspecialchars($row['ic']) . "</td>";
                  echo "<td class='w-1/6 px-4 py-3 text-center text-black'>
                                <span class='px-2 py-1 rounded-full text-sm " . getStatusColor($row['status']) . "'>
                                  " . htmlspecialchars($row['status']) . "
                                </span>
                              </td>";
                  echo "<td class='w-1/6 px-4 py-3 text-center text-black'>
                                <button 
                                  onclick=\"openReportPopup('" . htmlspecialchars($row['patient_id']) . "');\"
                                  class='bg-blue-600 text-white w-auto px-4 py-2 rounded-md hover:bg-blue-700 transition'>
                                  More
                                </button>
                              </td>";
                  echo "</tr>";
                }
              } else {
                echo "<tr><td colspan='6' class='px-6 py-4 text-center text-gray-500'>No patients found.</td></tr>";
              }
              ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- View Report Modal -->
    <div id="reportModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
      <div class="bg-white p-6 max-h-[80%] overflow-y-auto rounded-lg w-full max-w-4xl relative">

        <button onclick="closeReportPopup()" class="absolute top-2 right-2 text-gray-600 hover:text-black">✖</button>
        <h2 class="text-lg font-semibold mb-4">Wound Assessment Report</h2>
        <div id="reportLoading" class="hidden">
          <div class="flex justify-center items-center py-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          </div>
        </div>
        <div id="reportContent" class="text-sm text-gray-700">
          Loading...
        </div>
        <div id="reportError" class="hidden text-red-600 text-sm mt-2">
          Error loading report. Please try again.
        </div>
      </div>
    </div>











    <!-- New Patient Visit Modal -->
    <div id="visitModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-50">
      <div class="bg-white p-6 rounded-lg max-w-4xl w-full relative max-h-[90vh] overflow-y-auto">
        <button onclick="closeVisitModal()" class="absolute top-2 right-2 text-gray-600 hover:text-black">✖</button>
        <h2 class="text-xl font-semibold mb-4">New Wound Assessment</h2>
        <div id="formLoading" class="hidden">
          <div class="flex justify-center items-center py-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
          </div>
        </div>

        <form id="visit" class="space-y-4" action="test.php" method="POST" enctype="multipart/form-data">
          <!-- Patient Check -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Patient Check</h3>
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">NRIC Number</label>
                <input type="text" name="ic" id="ic" required
                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                  onblur="checkPatientExistence()">
                <div id="patientStatus" class="mt-1 text-sm"></div>
              </div>
            </div>
          </div>

          <!-- Visit Information -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Visit Information</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Visit Date</label>
                <input type="date" name="visit_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Visit Time</label>
                <input type="time" name="visit_time" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
            </div>
          </div>

          <!-- Patient History -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Patient History</h3>
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Chief Complaint</label>
                <textarea name="chief_complaint" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">History of Present Illness</label>
                <textarea name="history_illness" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
              </div>
            </div>
          </div>

          <!-- Vital Signs -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Vital Signs</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Blood Pressure (mmHg)</label>
                <input type="text" name="blood_pressure" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Heart Rate (bpm)</label>
                <input type="number" name="heart_rate" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Temperature (°C)</label>
                <input type="number" step="0.1" name="temperature" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">SPO2 (%)</label>
                <input type="number" name="spo2" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Random Blood Sugar (RBS)</label>
                <input type="number" name="rbs" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
              <div>
                <label class="block text-sm font-medium text-gray-700">Pain Score (0-10)</label>
                <input type="number" min="0" max="10" name="pain_score" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
            </div>
          </div>

          <!-- Wound Size -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Wound Measurement</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full border border-gray-300 text-center text-sm">
                <thead>
                  <tr class="bg-gray-100">
                    <th class="border px-2 py-2">No. Wound</th>
                    <th class="border px-2 py-2">1</th>
                    <th class="border px-2 py-2">2</th>
                    <th class="border px-2 py-2">3</th>
                    <th class="border px-2 py-2">4</th>
                    <th class="border px-2 py-2">5</th>
                    <th class="border px-2 py-2">6</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="border px-2 py-2 font-medium">Length (cm)</td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="lengths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="lengths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="lengths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="lengths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="lengths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="lengths[]" class="w-full border rounded px-1 py-1"></td>
                  </tr>
                  <tr>
                    <td class="border px-2 py-2 font-medium">Width (cm)</td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="widths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="widths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="widths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="widths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="widths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="widths[]" class="w-full border rounded px-1 py-1"></td>
                  </tr>
                  <tr>
                    <td class="border px-2 py-2 font-medium">Depth (cm)</td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="depths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="depths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="depths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="depths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="depths[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="number" step="0.1" name="depths[]" class="w-full border rounded px-1 py-1"></td>
                  </tr>
                  <tr>
                    <td class="border px-2 py-2 font-medium">Upload Image (JPG or PNG)</td>
                    <td class="border px-2 py-2 text-left">
                      <input type="file" name="wound_files[]" accept="image/jpeg, image/png"
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    </td>
                    <td class="border px-2 py-2 text-left">
                      <input type="file" name="wound_files[]" accept="image/jpeg, image/png"
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    </td>
                    <td class="border px-2 py-2 text-left">
                      <input type="file" name="wound_files[]" accept="image/jpeg, image/png"
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    </td>
                    <td class="border px-2 py-2 text-left">
                      <input type="file" name="wound_files[]" accept="image/jpeg, image/png"
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    </td>
                    <td class="border px-2 py-2 text-left">
                      <input type="file" name="wound_files[]" accept="image/jpeg, image/png"
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    </td>
                    <td class="border px-2 py-2 text-left">
                      <input type="file" name="wound_files[]" accept="image/jpeg, image/png"
                        class="block w-full border border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500" />
                    </td>
                  </tr>


                </tbody>
              </table>
            </div>
          </div>



          <!-- Infectional Information -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Infectional Information</h3>
            <div class="overflow-x-auto">
              <table class="min-w-full border border-gray-300 text-center text-sm">
                <thead>
                  <tr class="bg-gray-100">
                    <th class="border px-2 py-2">No. Wound</th>
                    <th class="border px-2 py-2">1</th>
                    <th class="border px-2 py-2">2</th>
                    <th class="border px-2 py-2">3</th>
                    <th class="border px-2 py-2">4</th>
                    <th class="border px-2 py-2">5</th>
                    <th class="border px-2 py-2">6</th>
                  </tr>
                </thead>
                <tbody>
                  <tr>
                    <td class="border px-2 py-2 font-medium">T</td>
                    <td class="border px-2 py-2"><input type="text" name="wound_type[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_type[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_type[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_type[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_type[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_type[]" class="w-full border rounded px-1 py-1"></td>
                  </tr>
                  <tr>
                    <td class="border px-2 py-2 font-medium">I</td>
                    <td class="border px-2 py-2"><input type="text" name="wound_location[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_location[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_location[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_location[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_location[]" class="w-full border rounded px-1 py-1"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_location[]" class="w-full border rounded px-1 py-1"></td>
                  </tr>
                  <tr>
                    <td class="border px-2 py-2 font-medium">M</td>
                    <td class="border px-2 py-2"><input type="text" name="wound_size[]" class="w-full border rounded px-1 py-1" placeholder="e.g., 5x2cm"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_size[]" class="w-full border rounded px-1 py-1" placeholder="e.g., 5x2cm"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_size[]" class="w-full border rounded px-1 py-1" placeholder="e.g., 5x2cm"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_size[]" class="w-full border rounded px-1 py-1" placeholder="e.g., 5x2cm"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_size[]" class="w-full border rounded px-1 py-1" placeholder="e.g., 5x2cm"></td>
                    <td class="border px-2 py-2"><input type="text" name="wound_size[]" class="w-full border rounded px-1 py-1" placeholder="e.g., 5x2cm"></td>
                  </tr>
                  <tr>
                    <td class="border px-2 py-2 font-medium">E</td>
                    <td class="border px-2 py-2"><textarea name="wound_description[]" rows="2" class="w-full border rounded px-1 py-1"></textarea></td>
                    <td class="border px-2 py-2"><textarea name="wound_description[]" rows="2" class="w-full border rounded px-1 py-1"></textarea></td>
                    <td class="border px-2 py-2"><textarea name="wound_description[]" rows="2" class="w-full border rounded px-1 py-1"></textarea></td>
                    <td class="border px-2 py-2"><textarea name="wound_description[]" rows="2" class="w-full border rounded px-1 py-1"></textarea></td>
                    <td class="border px-2 py-2"><textarea name="wound_description[]" rows="2" class="w-full border rounded px-1 py-1"></textarea></td>
                    <td class="border px-2 py-2"><textarea name="wound_description[]" rows="2" class="w-full border rounded px-1 py-1"></textarea></td>
                  </tr>
                </tbody>
              </table>
            </div>
          </div>


          <!-- Investigation Section -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Investigation</h3>
            <div class="grid grid-cols-1 gap-4">

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1 items-start">
                <label class="text-sm font-medium text-gray-700">Blood</label>
                <input type="text" name="investigation_blood" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1 items-start">
                <label class="text-sm font-medium text-gray-700">X-Ray</label>
                <input type="text" name="investigation_xray" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>

              <div class="grid grid-cols-1 md:grid-cols-2 gap-x-4 gap-y-1 items-start">
                <label class="text-sm font-medium text-gray-700">Culture</label>
                <input type="text" name="investigation_culture" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>

            </div>
          </div>

          <!-- Diagnosis -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Diagnosis</h3>
            <div class="grid grid-cols-1 gap-4">
              <div>
                <label class="block text-sm font-medium text-gray-700">Diagnosys</label>
                <input type="text" name="diagnosis" class="block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
              </div>
            </div>
          </div>

          
          <!-- Wound Type -->
          <div class="bg-gray-50 p-4 rounded-lg mb-4">
            <h3 class="text-lg font-medium mb-3">Wound Type</h3>
            <div class="grid grid-cols-2 md:grid-cols-3 gap-2">
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Cancer wound" class="mr-2"> Cancer wound
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Pressure Injury" class="mr-2"> Pressure Injury
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Diabetic Ulcer" class="mr-2"> Diabetic Ulcer
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Venous Ulcer" class="mr-2"> Venous Ulcer
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Surgical Wound" class="mr-2"> Surgical Wound
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Traumatic Wound" class="mr-2"> Traumatic Wound
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Burns" class="mr-2"> Burns
              </label>
              <label class="flex items-center">
                <input type="checkbox" name="wound_types[]" value="Others" class="mr-2"> Others
              </label>
            </div>
          </div>





          <div class="mt-6 flex justify-end space-x-3">
            <button type="button" onclick="closeVisitModal()" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600">
              Cancel
            </button>
            <button type="submit" id="submitButton" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">
              Save Assessment
            </button>
          </div>
        </form>
      </div>
    </div>

    <!-- Add Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Add Toastify JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>

    <?php include '../pages/footer.php'; ?>
  </div>
  </div>

  <script>
    function openReportPopup(patientId) {
      const modal = document.getElementById("reportModal");
      const reportContent = document.getElementById("reportContent");
      const reportLoading = document.getElementById("reportLoading");
      const reportError = document.getElementById("reportError");

      modal.classList.remove("hidden");
      reportContent.innerHTML = "";
      reportLoading.classList.remove("hidden");
      reportError.classList.add("hidden");

      const timeout = setTimeout(() => {
        reportLoading.classList.add("hidden");
        reportError.classList.remove("hidden");
        reportError.textContent = "Request timed out. Please try again.";
      }, 10000);

      fetch(`get_report.php?patient_id=${encodeURIComponent(patientId)}`)
        .then(response => {
          clearTimeout(timeout);
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.text();
        })
        .then(data => {
          reportLoading.classList.add("hidden");
          reportContent.innerHTML = data;
        })
        .catch(error => {
          clearTimeout(timeout);
          reportLoading.classList.add("hidden");
          reportError.classList.remove("hidden");
          reportError.textContent = "Error loading report: " + error.message;
          console.error("Fetch error:", error);
        });
    }

    function closeReportPopup() {
      const modal = document.getElementById("reportModal");
      modal.classList.add("hidden");
      document.getElementById("reportContent").innerHTML = "";
      document.getElementById("reportError").classList.add("hidden");
    }

    function toggleVisitModal() {
      const modal = document.getElementById("visitModal");
      modal.classList.toggle("hidden");
      if (!modal.classList.contains("hidden")) {
        document.getElementById("visitForm").reset();
        document.getElementById("patientStatus").innerHTML = "";
      }
    }

    function closeVisitModal() {
      const modal = document.getElementById("visitModal");
      modal.classList.add("hidden");
      document.getElementById("visitForm").reset();
      document.getElementById("patientStatus").innerHTML = "";
      document.getElementById("formLoading").classList.add("hidden");
    }

    function checkPatientExistence() {
      const ic = document.getElementById('ic').value.trim();
      if (!ic) return;

      fetch('check_patient.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `ic=${encodeURIComponent(ic)}`
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          const statusDiv = document.getElementById('patientStatus');
          if (data.exists) {
            statusDiv.innerHTML = '<span class="text-green-600">✓ Patient exists</span>';
          } else {
            statusDiv.innerHTML = '<span class="text-red-600">✗ Patient not found</span>';
            Toastify({
              text: data.message || "Patient not found. Please check the NRIC number.",
              duration: 5000,
              gravity: "top",
              position: "right",
              backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
              stopOnFocus: true
            }).showToast();
          }
        })
        .catch(error => {
          console.error('Error:', error);
          const statusDiv = document.getElementById('patientStatus');
          statusDiv.innerHTML = '<span class="text-red-600">Error checking patient status</span>';
          Toastify({
            text: "Error checking patient status. Please try again.",
            duration: 5000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
            stopOnFocus: true
          }).showToast();
        });
    }

    function validateForm() {
      const requiredFields = document.querySelectorAll('[required]');
      let isValid = true;

      requiredFields.forEach(field => {
        if (!field.value.trim()) {
          isValid = false;
          field.classList.add('border-red-500');
        } else {
          field.classList.remove('border-red-500');
        }
      });

      return isValid;
    }

    // Handle form submission
    document.getElementById('visitForm').addEventListener('submit', function(e) {
      e.preventDefault();

      if (!validateForm()) {
        Toastify({
          text: "Please fill in all required fields",
          duration: 5000,
          gravity: "top",
          position: "right",
          backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
          stopOnFocus: true
        }).showToast();
        return;
      }

      const submitButton = document.getElementById('submitButton');
      const formLoading = document.getElementById('formLoading');
      submitButton.disabled = true;
      formLoading.classList.remove("hidden");

      const ic = document.getElementById('ic').value.trim();

      // Check patient existence before submitting
      fetch('check_patient.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: `ic=${encodeURIComponent(ic)}`
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          if (!data.exists) {
            formLoading.classList.add("hidden");
            submitButton.disabled = false;
            Toastify({
              text: data.message || "Patient not found. Please check the NRIC number.",
              duration: 5000,
              gravity: "top",
              position: "right",
              backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
              stopOnFocus: true
            }).showToast();
            return;
          }

          // Proceed with form submission
          const formData = new FormData(this);

          return fetch('save_visit.php', {
            method: 'POST',
            body: formData
          });
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
          formLoading.classList.add("hidden");
          submitButton.disabled = false;

          if (data.success) {
            Toastify({
              text: "Wound assessment saved successfully!",
              duration: 3000,
              gravity: "top",
              position: "right",
              backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
              stopOnFocus: true
            }).showToast();
            closeVisitModal();
            window.location.reload();
          } else {
            Toastify({
              text: data.message || "Error saving wound assessment",
              duration: 5000,
              gravity: "top",
              position: "right",
              backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
              stopOnFocus: true
            }).showToast();
          }
        })
        .catch(error => {
          formLoading.classList.add("hidden");
          submitButton.disabled = false;
          console.error('Error:', error);
          Toastify({
            text: "An error occurred while saving the wound assessment.",
            duration: 5000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
            stopOnFocus: true
          }).showToast();
        });
    });
  </script>

  <script src="../assets/js/main.js"></script>
  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>