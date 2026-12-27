<?php
session_start();

// Check if user is logged in and has 'patient' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    // Not logged in or wrong role, redirect to login page
    header("Location: ../pages/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Doctor Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
        /* Mobile Responsive Styles */
        @media (max-width: 768px) {
            .search-fields {
                flex-direction: column;
            }
            .search-fields input {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .search-buttons {
                flex-direction: column;
                width: 100%;
            }
            .search-buttons button, .search-buttons a {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            .table-container {
                overflow-x: auto;
                -webkit-overflow-scrolling: touch;
            }
            .table-container table {
                min-width: 800px;
            }
            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
            .action-buttons button {
                width: 100%;
            }
            .modal-content {
                width: 95%;
                margin: 1rem;
                padding: 1rem;
            }
            .modal-grid {
                grid-template-columns: 1fr;
            }
            .modal-input-group {
                flex-direction: column;
            }
            .modal-input-group > div {
                width: 100%;
                margin-bottom: 1rem;
            }
        }
    </style>
</head>

<body class="bg-gray-100 max-h-screen flex-1 md:pl-64 pt-2 px-4">
  <?php include 'navbar.php'; ?>
  
  <div class="flex-1 sm:px-8 w-full">
    <?php include '../connect.php'; 
      // Actually get the patient's name
      $stmt = $conn->prepare("SELECT doctor_name FROM doctor WHERE doctor_id = ?");
      $stmt->bind_param("i", $_SESSION['user_id']);
      $stmt->execute();
      $result = $stmt->get_result();
      if ($row = $result->fetch_assoc()) {
        $doctorName = $row['doctor_name'];
      } else {
        $doctorName = "Unknown Doctor";
      }
      // Set the page details
      $title = "Patient Overview";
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
        <div class="search-fields flex flex-col sm:flex-row gap-4 w-full">
          <input type="text" name="searchpatient_id" placeholder="Patient ID" value="<?php echo isset($_GET['searchpatient_id']) ? htmlspecialchars($_GET['searchpatient_id']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <input type="text" name="searchpatient_name" placeholder="Patient Name" value="<?php echo isset($_GET['searchpatient_name']) ? htmlspecialchars($_GET['searchpatient_name']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
          <input type="text" name="searchpatient_ic" placeholder="Identification Number" value="<?php echo isset($_GET['searchpatient_ic']) ? htmlspecialchars($_GET['searchpatient_ic']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="search-buttons flex flex-col sm:flex-row gap-4 mt-4">
          <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md">
            Search
          </button>
          <a href="patient_management.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center">
            Reset
          </a>
        </div>
      </form>
    </div>

    <!-- Patient Table -->
    <div class="bg-white p-6 rounded shadow-lg mb-6">
      <div class="table-container overflow-x-auto">
        <div class="h-[400px] overflow-y-auto">
          <table class="min-w-full border-collapse">
            <thead class="sticky top-0 z-20 bg-blue-800 text-white">
              <tr>
                <th class="px-4 py-3 text-left">Patient ID</th>
                <th class="px-4 py-3 text-left">Name</th>
                <th class="px-4 py-3 text-left">Phone Number</th>
                <th class="px-4 py-3 text-left">Address</th>
                <th class="px-4 py-3 text-left">Identification Number</th>
                <th class="px-4 py-3 text-left">Action</th>
              </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
              <?php 
                $searchpatient_id = isset($_GET['searchpatient_id']) ? $conn->real_escape_string($_GET['searchpatient_id']) : '';
                $searchpatient_name = isset($_GET['searchpatient_name']) ? $conn->real_escape_string($_GET['searchpatient_name']) : '';
                $searchpatient_ic = isset($_GET['searchpatient_ic']) ? $conn->real_escape_string($_GET['searchpatient_ic']) : '';
                
                $query = "SELECT * FROM patient WHERE 1=1";
                $params = [];
                $types = "";
                
                if (!empty($searchpatient_id)) {
                  $query .= " AND patient_id LIKE ?";
                  $params[] = "%$searchpatient_id%";
                  $types .= "s";
                }
                if (!empty($searchpatient_name)) {
                  $query .= " AND patient_name LIKE ?";
                  $params[] = "%$searchpatient_name%";
                  $types .= "s";
                }
                if (!empty($searchpatient_ic)) {
                  $query .= " AND ic LIKE ?";
                  $params[] = "%$searchpatient_ic%";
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
                    echo "<tr class='hover:bg-gray-100'>";
                    echo "<td class='px-4 py-3'>" . htmlspecialchars($row['patient_id']) . "</td>";
                    echo "<td class='px-4 py-3'>" . htmlspecialchars($row['patient_name']) . "</td>";
                    echo "<td class='px-4 py-3'>" . htmlspecialchars($row['phone_number']) . "</td>";
                    echo "<td class='px-4 py-3'>" . htmlspecialchars($row['address']) . "</td>";
                    echo "<td class='px-4 py-3'>" . htmlspecialchars($row['ic']) . "</td>";
                    echo "<td class='px-4 py-3 action-buttons flex gap-2'>
                            <button onClick='openModal(" . json_encode($row) . ")' class='bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out'>
                              More
                            </button>
                          </td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='6' class='justify-center items-center text-center h-[400px] text-gray-500'>No patient found.</td></tr>";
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


<!-- Add Doctor Modal -->
 <!-- Modal Background -->
<div id="doctorModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden">
  <!-- Modal Box -->
  <div class="bg-white p-6 rounded-xl shadow-lg w-[90%] w-auto h-auto relative">
    <h2 class="text-2xl font-semibold mb-10">New Doctor</h2>
    
    <!-- Form or Content -->
    <form action="./borang_process.php" method="POST" class="space-y-4">
      <div class="flex gap-4">
      <div class="flex flex-col">
        <label for="doctor_name" class="text-indigo-800 pb-2">Name</label>
        <input type="text" name="doctor_id" placeholder="Fullname" required
          class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div class="flex flex-col">
        <label for="doctor_name" class="text-indigo-800 pb-2">NRIC Number</label>
        <input type="text" name="doctor_id" placeholder="Identification Number" required
          class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      </div>
      <!-- Row 2 -->
      <div class="flex gap-4">
      <div class="flex flex-col">
        <label for="doctor_name" class="text-indigo-800 pb-2">Phone Number</label>
        <input type="text" name="doctor_id" placeholder="Phone Number" required
          class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <div class="flex flex-col">
        <label for="doctor_name" class="text-indigo-800 pb-2">Address</label>
        <input type="text" name="doctor_id" placeholder="Address" required
          class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      </div>
      <div class="flex gap-4">
      <div class="flex flex-col">
        <label for="doctor_name" class="text-indigo-800 pb-2">Specialization</label>
        <input type="text" name="doctor_id" placeholder="Specialization" required
          class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      </div>
      <div class="flex gap-4 pt-10">
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 w-32 rounded hover:bg-blue-500">Save</button>
        <button type="submit" class="bg-gray-600 text-white px-4 py-2 w-32 rounded hover:bg-gray-500">Reset</button>
      </div>
    </form>

    <!-- Close Button -->
    <button onclick="toggleModal()" class="absolute top-2 right-4 text-gray-500 hover:text-gray-700 text-3xl">&times;</button>
  </div>
</div>
<script>
  function toggleModal() {
    const modal = document.getElementById('doctorModal');
    modal.classList.toggle('hidden');
  }
</script>

<!-- View Patient Modal -->
<div id="viewModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden p-4">
    <div class="modal-content bg-white p-6 rounded-xl shadow-lg w-full max-w-2xl h-auto relative">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-semibold text-[#2a2185]">Patient Details</h2>
            <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700 text-3xl">&times;</button>
        </div>
        
        <div class="space-y-6">
            <div class="modal-grid grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="space-y-2">
                    <label class="text-gray-600 block">Patient ID</label>
                    <input type="text" id="viewPatientId" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Name</label>
                    <input type="text" id="viewPatientName" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Age</label>
                    <input type="text" id="viewPatientAge" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Gender</label>
                    <input type="text" id="viewPatientGender" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Race</label>
                    <input type="text" id="viewPatientRace" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Occupation</label>
                    <input type="text" id="viewPatientOccupation" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Phone Number</label>
                    <input type="text" id="viewPatientPhone" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Address</label>
                    <input type="text" id="viewPatientAddress" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
                <div class="space-y-2">
                    <label class="text-gray-600 block">Identification Number</label>
                    <input type="text" id="viewPatientIC" readonly 
                        class="w-full border border-gray-300 rounded-md px-4 py-2 bg-gray-50 text-gray-800">
                </div>
            </div>
        </div>
    </div>
</div>

<script>
function openModal(patientData) {
  const modal = document.getElementById('viewModal');
  document.getElementById('viewPatientId').value = patientData.patient_id || 'No data found';
  document.getElementById('viewPatientName').value = patientData.patient_name || 'No data found';
  document.getElementById('viewPatientAge').value = patientData.age || 'No data found';
  document.getElementById('viewPatientGender').value = patientData.gender || 'No data found';
  document.getElementById('viewPatientRace').value = patientData.race || 'No data found';
  document.getElementById('viewPatientOccupation').value = patientData.occupation || 'No data found';
  document.getElementById('viewPatientPhone').value = patientData.phone_number || 'No data found';
  document.getElementById('viewPatientAddress').value = patientData.address || 'No data found';
  document.getElementById('viewPatientIC').value = patientData.ic || 'No data found';
  modal.classList.remove('hidden');
}

function closeModal() {
  const modal = document.getElementById('viewModal');
  modal.classList.add('hidden');
}
</script>
    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
