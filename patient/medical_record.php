<?php
  session_start();  // Start the session
  include '../connect.php';
  // Check if the user is an admin (i.e., check if role is set and equals 'administrator')
  if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'patient') {
    // If not an admin, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as an patient to access this page.";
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

      // Actually get the patient's name
      $stmt = $conn->prepare("SELECT patient_name FROM patient WHERE patient_id = ?");
      $stmt->bind_param("i", $_SESSION['user_id']);
      $stmt->execute();
      $result = $stmt->get_result();
      
      if ($row = $result->fetch_assoc()) {
          $patientName = $row['patient_name'];
      } else {
          $patientName = "Unknown patient"; // fallback
      }
      
      // Set the page details
      $title = "Medical Records";
      $navigator = "patient";
      $userDetails = [
          'name' => $patientName,
          'description' => 'patient'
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
                                $searchpatient_id = isset($_GET['searchpatient_id']) ? $_GET['searchpatient_id'] : '';
                                $searchpatient_name = isset($_GET['searchpatient_name']) ? $_GET['searchpatient_name'] : '';
                                $searchpatient_phone = isset($_GET['searchpatient_phone']) ? $_GET['searchpatient_phone'] : '';
                                $date_from = isset($_GET['date_from']) ? $_GET['date_from'] : '';

                                $query = "SELECT mr.*, p.patient_name, p.ic, p.phone_number 
                                         FROM medical_record mr 
                                         JOIN patient p ON mr.patient_id = p.patient_id 
                                         WHERE mr.patient_id = ?";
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
        </div>
    </div>

    <script>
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
    </script>

    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>