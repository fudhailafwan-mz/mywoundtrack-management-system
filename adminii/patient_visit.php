<?php
session_start();  // Start the session

// Check if the user is an admin (i.e., check if role is set and equals 'administrator')
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    // If not an admin, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as an administrator to access this page.";
    header("Location: ../pages/login.php");
    exit();
}
include '../connect.php';

// Function to get status color
function getStatusColor($status) {
    switch (strtolower($status)) {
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
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              clifford: '#da373d',
            }
          }
        },
        plugins: [
          function({addBase, theme}) {
            addBase({
              'input[type="text"]': {
                borderWidth: '1px',
                borderColor: theme('colors.gray.300'),
                borderRadius: theme('borderRadius.md'),
                padding: theme('spacing.2'),
                '&:focus': {
                  outline: 'none',
                  borderColor: theme('colors.blue.500'),
                  boxShadow: `0 0 0 2px ${theme('colors.blue.100')}`,
                },
              },
              'input[type="date"]': {
                borderWidth: '1px',
                borderColor: theme('colors.gray.300'),
                borderRadius: theme('borderRadius.md'),
                padding: theme('spacing.2'),
                '&:focus': {
                  outline: 'none',
                  borderColor: theme('colors.blue.500'),
                  boxShadow: `0 0 0 2px ${theme('colors.blue.100')}`,
                },
              },
              'textarea': {
                borderWidth: '1px',
                borderColor: theme('colors.gray.300'),
                borderRadius: theme('borderRadius.md'),
                padding: theme('spacing.2'),
                '&:focus': {
                  outline: 'none',
                  borderColor: theme('colors.blue.500'),
                  boxShadow: `0 0 0 2px ${theme('colors.blue.100')}`,
                },
              },
              'select': {
                borderWidth: '1px',
                borderColor: theme('colors.gray.300'),
                borderRadius: theme('borderRadius.md'),
                padding: theme('spacing.2'),
                '&:focus': {
                  outline: 'none',
                  borderColor: theme('colors.blue.500'),
                  boxShadow: `0 0 0 2px ${theme('colors.blue.100')}`,
                },
              }
            })
          }
        ]
      }
    </script>
    <title>Patient First Time Visit</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <style>
        * {
            font-family: 'Poppins', sans-serif;
        }
    </style>
    <script>
      function toggleVisitModal() {
        const modal = document.getElementById('visitModal');
        modal.classList.toggle('hidden');
      }

      function closeVisitModal() {
        const modal = document.getElementById('visitModal');
        modal.classList.add('hidden');
        // Reset form when closing
        document.getElementById('visitForm').reset();
        document.getElementById('patientStatus').innerHTML = '';
      }

      function validateForm() {
        const form = document.getElementById('visitForm');
        const requiredFields = form.querySelectorAll('[required]');
        let isValid = true;

        requiredFields.forEach(field => {
          if (!field.value.trim()) {
            isValid = false;
            field.classList.add('border-red-500');
            // Add error message below the field
            const errorDiv = document.createElement('div');
            errorDiv.className = 'text-red-500 text-sm mt-1';
            errorDiv.textContent = 'This field is required';
            field.parentNode.appendChild(errorDiv);
          } else {
            field.classList.remove('border-red-500');
            // Remove any existing error message
            const errorDiv = field.parentNode.querySelector('.text-red-500');
            if (errorDiv) {
              errorDiv.remove();
            }
          }
        });

        return isValid;
      }

      document.getElementById('visitForm').addEventListener('submit', function(e) {
        // Remove any existing error messages
        const errorMessages = this.querySelectorAll('.text-red-500');
        errorMessages.forEach(msg => msg.remove());

        if (!validateForm()) {
          e.preventDefault();
          alert('Please fill in all required fields');
        }
      });

      function checkPatientExistence() {
        const ic = document.getElementById('ic').value;
        const statusDiv = document.getElementById('patientStatus');
        
        if (!ic) {
          statusDiv.innerHTML = '';
          return;
        }

        fetch('check_patient.php', {
          method: 'POST',
          headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
          },
          body: 'ic=' + encodeURIComponent(ic)
        })
        .then(response => response.json())
        .then(data => {
          if (data.exists) {
            statusDiv.innerHTML = '<span class="text-green-600">Patient found in the system</span>';
          } else {
            statusDiv.innerHTML = '<span class="text-red-600">Patient not found in the system</span>';
          }
        })
        .catch(error => {
          statusDiv.innerHTML = '<span class="text-red-600">Error checking patient status. Please try again.</span>';
          console.error('Error:', error);
        });
      }
    </script>
  </head>
  <body class="bg-gray-100 max-h-screen flex-1 md:pl-64 pt-2 px-4">
    <?php include 'navbar.php'; ?>
    <div class="flex-1 sm:px-8 w-full">
      <?php  
        $title = "Wound Assessment Form Management";
        $navigator = "Wound Assessment Form";
        $userDetails = ['name' => 'Admin', 'description' => 'Administrator'];
        include '../header.php'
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
        <div class="bg-white max-h-[90%] overflow-y-auto p-6 rounded-lg max-w-md w-full relative">
          <button onclick="closeReportPopup()" class="absolute top-2 right-2 text-gray-600 hover:text-black">✖</button>
          <h2 class="text-lg font-semibold mb-4">Wound Assessment Report</h2>
          <div id="reportContent" class="text-sm text-gray-700">
            Loading...
          </div>
        </div>
      </div>

      <!-- New Patient Visit Modal -->
      <div id="visitModal" class="fixed inset-0 bg-black bg-opacity-50 flex justify-center items-center hidden z-[9999] overflow-y-auto">
        <div class="bg-white p-6 rounded-lg max-h-[90%] overflow-y-auto max-w-4xl w-full relative my-8 mx-4">
          <button onclick="closeVisitModal()" class="absolute top-4 right-4 text-gray-600 hover:text-black text-2xl">&times;</button>
          <h2 class="text-xl font-semibold mb-4">New Wound Assessment</h2>
          <form id="visitForm" action="save_visit.php" method="POST" class="space-y-4">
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

            <!-- Assessment Information -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
              <h3 class="text-lg font-medium mb-3">Assessment Information</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Assessment Date</label>
                  <input type="date" name="assessment_date" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Chief Complaint</label>
                  <textarea name="chief_complaint" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>
              </div>
            </div>

            <!-- Medical History -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
              <h3 class="text-lg font-medium mb-3">Medical History</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Diabetes</label>
                  <input type="text" name="diabetes" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Hypertension</label>
                  <input type="text" name="hypertension" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Peripheral Venous</label>
                  <input type="text" name="peripheral_venous" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Diabetes Value</label>
                  <input type="number" step="0.01" name="diabetes_value" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">BMI</label>
                  <input type="number" step="0.01" name="bmi" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Autoimmune Disease</label>
                  <input type="text" name="autoimmune_disease" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Cancer/Malignancy</label>
                  <input type="text" name="cancer_malignancy" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Smoker</label>
                  <input type="text" name="smoker" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Other Disease</label>
                  <select name="other_disease" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Disease</option>
                    <option value="CKD">CKD</option>
                    <option value="IHD">IHD</option>
                    <option value="CVA">CVA</option>
                    <option value="COPD">COPD</option>
                    <option value="OTHER">Other</option>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Current Dressing</label>
                  <textarea name="current_dressing" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Social History</label>
                  <textarea name="social_history" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                </div>
              </div>
            </div>

            <!-- Vital Signs -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
              <h3 class="text-lg font-medium mb-3">Vital Signs</h3>
              <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Blood Pressure</label>
                  <input type="text" name="bp_vital_sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Heart Rate</label>
                  <input type="text" name="hr_vital_sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">SpO2</label>
                  <input type="text" name="spo2_vital_sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Temperature</label>
                  <input type="text" name="temp_vital_sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">RBS</label>
                  <input type="text" name="rbs_vital_sign" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Pain Score</label>
                  <input type="text" name="pain_score" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
              </div>
            </div>

            <!-- Wound Assessment -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
              <h3 class="text-lg font-medium mb-3">Wound Assessment</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Bil Luka</label>
                  <select name="bil_luka" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                    <option value="">Select Number</option>
                    <?php for($i = 1; $i <= 10; $i++): ?>
                      <option value="<?php echo $i; ?>"><?php echo $i; ?></option>
                    <?php endfor; ?>
                  </select>
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Length (cm)</label>
                  <input type="number" step="0.01" name="panjang_cm" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Width (cm)</label>
                  <input type="number" step="0.01" name="lebar_cm" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Depth (cm)</label>
                  <input type="number" step="0.01" name="dalam_cm" required class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">T Penilaian</label>
                  <input type="text" name="t_penilaian" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">I Penilaian</label>
                  <input type="text" name="i_penilaian" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">M Penilaian</label>
                  <input type="text" name="m_penilaian" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">E Penilaian</label>
                  <input type="text" name="e_penilaian" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
              </div>
            </div>

            <!-- Tests -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
              <h3 class="text-lg font-medium mb-3">Tests</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Blood Test</label>
                  <input type="text" name="blood_test" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">X-Ray Test</label>
                  <input type="text" name="xray_test" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Culture Test</label>
                  <input type="text" name="culture_test" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
              </div>
            </div>

            <!-- Wound Type -->
            <div class="bg-gray-50 p-4 rounded-lg mb-4">
              <h3 class="text-lg font-medium mb-3">Wound Type</h3>
              <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                  <label class="block text-sm font-medium text-gray-700">Cancer Wound</label>
                  <input type="text" name="cancer_wound" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Pressure Ulcer</label>
                  <input type="text" name="pressure_ulcer" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Diabetic Ulcer</label>
                  <input type="text" name="diabetic_ulcer" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Venous Ulcer</label>
                  <input type="text" name="venous_ulcer" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Surgical Wound</label>
                  <input type="text" name="surgical_wound" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Traumatic Wound</label>
                  <input type="text" name="traumatic_wound" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Burns</label>
                  <input type="text" name="burns" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
                <div>
                  <label class="block text-sm font-medium text-gray-700">Other Wound</label>
                  <input type="text" name="other_wound" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                </div>
              </div>
            </div>

            <div class="mt-6 flex justify-end space-x-3">
              <button type="button" onclick="closeVisitModal()" class="px-4 py-2 bg-gray-500 text-white rounded-md hover:bg-gray-600 transition-colors duration-200">
                Cancel
              </button>
              <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 transition-colors duration-200">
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
      // Show the modal
      const modal = document.getElementById("reportModal");
      modal.classList.remove("hidden");

      // Load the report using AJAX
      const reportContent = document.getElementById("reportContent");
      reportContent.innerHTML = "Loading...";

      fetch(`get_report.php?patient_id=${encodeURIComponent(patientId)}`)
        .then(response => response.text())
        .then(data => {
          reportContent.innerHTML = data;
        })
        .catch(error => {
          reportContent.innerHTML = "Error loading report.";
          console.error("Fetch error:", error);
        });
    }

    function closeReportPopup() {
      const modal = document.getElementById("reportModal");
      modal.classList.add("hidden");
    }

    function toggleVisitModal() {
      const modal = document.getElementById("visitModal");
      modal.classList.toggle("hidden");
    }

    function closeVisitModal() {
      const modal = document.getElementById("visitModal");
      modal.classList.add("hidden");
    }

    function checkPatientExistence() {
      const ic = document.getElementById('ic').value;
      const statusDiv = document.getElementById('patientStatus');
      
      if (!ic) {
        statusDiv.innerHTML = '';
        return;
      }

      fetch('check_patient.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'ic=' + encodeURIComponent(ic)
      })
      .then(response => response.json())
      .then(data => {
        if (data.exists) {
          statusDiv.innerHTML = '<span class="text-green-600">Patient found in the system</span>';
        } else {
          statusDiv.innerHTML = '<span class="text-red-600">Patient not found in the system</span>';
        }
      })
      .catch(error => {
        statusDiv.innerHTML = '<span class="text-red-600">Error checking patient status. Please try again.</span>';
        console.error('Error:', error);
      });
    }

    // Handle form submission
    document.getElementById('visitForm').addEventListener('submit', function(e) {
      e.preventDefault();
      
      const ic = document.getElementById('ic').value.trim();
      if (!ic) {
        Toastify({
          text: "Please enter NRIC number",
          duration: 5000,
          gravity: "top",
          position: "right",
          backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
          stopOnFocus: true
        }).showToast();
        return;
      }

      // Validate required fields
      const requiredFields = {
        'assessment_date': 'Assessment Date',
        'chief_complaint': 'Chief Complaint',
        'diabetes': 'Diabetes',
        'hypertension': 'Hypertension',
        'peripheral_venous': 'Peripheral Venous',
        'diabetes_value': 'Diabetes Value',
        'bmi': 'BMI',
        'bil_luka': 'Bil Luka',
        'panjang_cm': 'Length (cm)',
        'lebar_cm': 'Width (cm)',
        'dalam_cm': 'Depth (cm)',
        'other_disease': 'Other Disease'
      };

      for (const [field, label] of Object.entries(requiredFields)) {
        const value = this.elements[field]?.value.trim();
        if (!value) {
          Toastify({
            text: `${label} is required`,
            duration: 5000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
            stopOnFocus: true
          }).showToast();
          return;
        }
      }

      // Validate numeric fields
      const numericFields = {
        'diabetes_value': 'Diabetes Value',
        'bmi': 'BMI',
        'panjang_cm': 'Length (cm)',
        'lebar_cm': 'Width (cm)',
        'dalam_cm': 'Depth (cm)'
      };

      for (const [field, label] of Object.entries(numericFields)) {
        const value = this.elements[field]?.value.trim();
        if (value && isNaN(value)) {
          Toastify({
            text: `${label} must be a number`,
            duration: 5000,
            gravity: "top",
            position: "right",
            backgroundColor: "linear-gradient(to right, #ff0000, #ff4444)",
            stopOnFocus: true
          }).showToast();
          return;
        }
      }
      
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
        
        fetch('save_visit.php', {
          method: 'POST',
          body: formData
        })
        .then(response => {
          if (!response.ok) {
            throw new Error('Network response was not ok');
          }
          return response.json();
        })
        .then(data => {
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
      })
      .catch(error => {
        console.error('Error checking patient:', error);
        Toastify({
          text: "An error occurred while checking patient status.",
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
