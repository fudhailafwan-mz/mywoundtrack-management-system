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

  // Handle appointment completion
  if (isset($_GET['complete'])) {
    $appointment_id = $conn->real_escape_string($_GET['complete']);
    
    $stmt = $conn->prepare("UPDATE appointment SET status = 'completed' WHERE appointment_id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $appointment_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Appointment marked as completed successfully.";
    } else {
        $_SESSION['error_message'] = "Error completing appointment: " . $stmt->error;
    }
    
    header("Location: appointment_management.php");
    exit();
  }

  // Handle delete operation
  if (isset($_GET['delete'])) {
    $appointment_id = $conn->real_escape_string($_GET['delete']);
    
    $stmt = $conn->prepare("DELETE FROM appointment WHERE appointment_id = ? AND doctor_id = ?");
    $stmt->bind_param("ii", $appointment_id, $_SESSION['user_id']);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Appointment deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting appointment: " . $stmt->error;
    }
    
    header("Location: appointment_management.php");
    exit();
  }

  // Handle appointment status update
  if (isset($_POST['complete_appointment']) && isset($_POST['appointment_id'])) {
    $appointment_id = $_POST['appointment_id'];
    $update_status = $conn->prepare("UPDATE appointment SET status = 'completed' WHERE appointment_id = ?");
    $update_status->bind_param("i", $appointment_id);
    
    if ($update_status->execute()) {
      header("Location: appointment_management.php?success=Appointment marked as completed");
      exit();
    } else {
      header("Location: appointment_management.php?error=Failed to update appointment status");
      exit();
    }
  }

  // Get doctor's name
  $stmt = $conn->prepare("SELECT doctor_name FROM doctor WHERE doctor_id = ?");
  $stmt->bind_param("i", $_SESSION['user_id']);
  $stmt->execute();
  $result = $stmt->get_result();
  $doctorName = $result->fetch_assoc()['doctor_name'] ?? "Unknown doctor";

  // Set the page details
  $title = "Appointment Management";
  $navigator = "doctors";
  $userDetails = [
      'name' => $doctorName,
      'description' => 'doctor'
  ];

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
    <!-- Toastify CSS -->
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
    <!-- Toastify JS -->
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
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
            .search-fields input, .search-fields select {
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
                min-width: 600px;
            }
            .action-buttons {
                flex-direction: column;
                gap: 0.5rem;
            }
            .action-buttons button, .action-buttons a {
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
        }
        /* Toastify Customization */
        .toastify {
            padding: 12px 20px;
            color: #fff;
            display: inline-block;
            box-shadow: 0 3px 6px -1px rgba(0, 0, 0, 0.12), 0 10px 36px -4px rgba(77, 96, 232, 0.3);
            position: fixed;
            z-index: 1000;
            max-width: calc(50% - 20px);
            border-radius: 0.5rem;
        }
    </style>
    <script>
        // Show success/error messages using Toastify
        <?php if (isset($_SESSION['success_message'])): ?>
            Toastify({
                text: "<?php echo $_SESSION['success_message']; ?>",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                stopOnFocus: true
            }).showToast();
            <?php unset($_SESSION['success_message']); ?>
        <?php endif; ?>

        <?php if (isset($_SESSION['error_message'])): ?>
            Toastify({
                text: "<?php echo $_SESSION['error_message']; ?>",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
                stopOnFocus: true
            }).showToast();
            <?php unset($_SESSION['error_message']); ?>
        <?php endif; ?>
    </script>
</head>

<body class="bg-gray-100 max-h-screen flex-1 md:pl-64 pt-2 px-4">

    <?php include 'navbar.php'; ?>

    <div class="flex-1 sm:px-8 w-full">
    <?php 
      // Display error messages
      if (isset($_SESSION['error_message'])) {
        echo '<div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative mb-4" role="alert">
                <span class="block sm:inline">' . $_SESSION['error_message'] . '</span>
                <span class="absolute top-0 bottom-0 right-0 px-4 py-3">
                  <button onclick="this.parentElement.parentElement.remove()" class="text-red-500 hover:text-red-700">
                    <span class="material-symbols-outlined">close</span>
                  </button>
                </span>
              </div>';
        unset($_SESSION['error_message']);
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
      $title = "Appointment Management";
      $navigator = "doctors";
      $userDetails = [
          'name' => $doctorName,
          'description' => 'doctor'
      ];
      
      include '../header.php';
    ?>

      <!-- Search Panel -->
    <?php
      $doctor_id = $_SESSION['user_id'];  // Get the logged-in doctor's ID

      $sql = "SELECT a.*, p.patient_name, d.doctor_name, a.appointment_notes 
        FROM appointment a
        JOIN patient p ON a.patient_id = p.patient_id
        JOIN doctor d ON a.doctor_id = d.doctor_id
        WHERE a.doctor_id = ?";
      
      $params = [$doctor_id];
      $types = "i";
      
      // Apply filters if present
      if (!empty($_GET['searchappointment_id'])) {
        $sql .= " AND a.appointment_id LIKE ?";
        $params[] = "%" . $conn->real_escape_string($_GET['searchappointment_id']) . "%";
        $types .= "s";
      }
      if (!empty($_GET['searchpatient_name'])) {
        $sql .= " AND p.patient_name LIKE ?";
        $params[] = "%" . $conn->real_escape_string($_GET['searchpatient_name']) . "%";
        $types .= "s";
      }
      if (!empty($_GET['searchappointment_date'])) {
        $sql .= " AND DATE(a.appointment_date) = ?";
        $params[] = $conn->real_escape_string($_GET['searchappointment_date']);
        $types .= "s";
      }
      if (!empty($_GET['searchstatus'])) {
        $sql .= " AND a.status LIKE ?";
        $params[] = "%" . $conn->real_escape_string($_GET['searchstatus']) . "%";
        $types .= "s";
      }
      
      $sql .= " ORDER BY a.appointment_date DESC";
      
      // Prepare and execute
      $stmt = $conn->prepare($sql);
      if ($stmt) {
        if ($params) {
          $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
      } else {
        // Handle error
        echo "Error preparing statement: " . $conn->error;
        $result = null;
      }
    ?>

      <div class="flex flex-col w-full rounded bg-white p-6 mb-6 shadow-lg">
        <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
          <h2 class="text-xl font-semibold text-[#2a2185]">Panel Carian</h2>
        </div>
        <form method="GET" class="flex flex-col gap-4 mb-4">
          <div class="search-fields flex flex-col sm:flex-row gap-4 w-full">
            <input type="text" name="searchappointment_id" placeholder="Appointment ID" value="<?php echo isset($_GET['searchappointment_id']) ? htmlspecialchars($_GET['searchappointment_id']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="searchpatient_name" placeholder="Patient Name" value="<?php echo isset($_GET['searchpatient_name']) ? htmlspecialchars($_GET['searchpatient_name']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="date" name="searchappointment_date" value="<?php echo isset($_GET['searchappointment_date']) ? htmlspecialchars($_GET['searchappointment_date']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <select name="searchstatus" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
              <option value="">Select Status</option>
              <option value="pending" <?php if(isset($_GET['searchstatus']) && $_GET['searchstatus'] === 'pending') echo 'selected'; ?>>Pending</option>
              <option value="completed" <?php if(isset($_GET['searchstatus']) && $_GET['searchstatus'] === 'completed') echo 'selected'; ?>>Completed</option>
            </select>
          </div>
          <div class="search-buttons flex flex-col sm:flex-row gap-4 mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md">
              Search
            </button>
            <a href="appointment_management.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center">
              Reset
            </a>
          </div>
        </form>
      </div>

      <!-- Appointment Table -->
      <div class="bg-white p-6 rounded-lg shadow-md mb-6">
        <div class="sticky top-0 z-30 bg-white py-2">
          <button onClick="toggleModal()" class="bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out">
            Set Appointment
          </button>
        </div>
        <div class="table-container overflow-x-auto">
          <div class="h-[400px] overflow-y-auto">
            <table class="min-w-full border-collapse table-auto">
              <thead class="bg-blue-800 text-white sticky top-0 z-10 text-sm">
                <tr>
                  <th class="px-6 py-3 text-left">Appoinment ID</th>
                  <th class="px-6 py-3 text-left">Patient Name</th>
                  <th class="px-6 py-3 text-left">Appointment Date</th>
                  <th class="px-6 py-3 text-left">Appointment Time</th>
                  <th class="px-6 py-3 text-left">Status</th>
                  <th class="px-6 py-3 text-left">Action</th>
                </tr>
              </thead>
              <tbody class="bg-white divide-y divide-gray-200 text-sm">
                <?php 
                if ($result->num_rows > 0) {
                  while ($row = $result->fetch_assoc()) {
                    echo "<tr class='hover:bg-gray-50'>";
                    echo "<td class='px-6 py-3'>" . htmlspecialchars($row['appointment_id']) . "</td>";
                    echo "<td class='px-6 py-3'>" . htmlspecialchars($row['patient_name']) . "</td>";
                    echo "<td class='px-6 py-3'>" . htmlspecialchars($row['appointment_date']) . "</td>";
                    echo "<td class='px-6 py-3'>" . htmlspecialchars($row['appointment_time']) . "</td>";
                    echo "<td class='px-6 py-3'>";
                    echo "<span class='px-2 py-1 rounded-full text-sm " . getStatusColor($row['status']) . "'>";
                    echo htmlspecialchars($row['status']);
                    echo "</span>";
                    echo "</td>";
                    echo "<td class='action-buttons flex px-6 py-3 gap-x-4'>
                            <button onClick='openViewAppointmentModal(" . $row['appointment_id'] . ", \"" . $row['patient_name'] . "\", \"" . $row['appointment_date'] . "\", \"" . $row['appointment_time'] . "\", \"" . $row['status'] . "\")' class='bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out'>
                              More
                            </button>
                            <a href='#' onclick='openDeleteConfirmationModal(" . htmlspecialchars($row['appointment_id']) . "); return false;' " .
                               "class='bg-red-600 text-white w-9 h-9 flex items-center justify-center rounded-md hover:bg-red-700 transition'>";
                    echo "<span class='material-symbols-outlined'>delete</span>";
                    echo "</a>";
                    echo "</td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='7' class='text-center text-gray-500 py-10'>No appointments found.</td></tr>";
                }
                ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

  <?php include '../pages/footer.php'; ?>
</div>
</div>
 

<!-- Add Appointment Modal -->
<div id="appointmentModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden p-4">
  <!-- Modal Box -->
  <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] relative overflow-hidden">
    <h2 class="text-2xl font-semibold mb-6 text-center">New Appointment</h2>
    <!-- Form Container (scrollable) -->
    <div class="overflow-y-auto max-h-[70vh] px-2">
      <form action="doctor_process.php" method="POST" class="space-y-6">
        <!-- Row 1 -->
        <div class="flex flex-col md:flex-row gap-4">
        <div class="flex flex-col w-full">
            <label for="patient_ic" class="text-indigo-800 pb-2">Patient NRIC Number</label>
            <input type="text" name="patient_ic" placeholder="NRIC Number" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
          </div>
          <!-- Calendar -->
          <div class="flex flex-col w-full">
  <label for="appointment_date" class="text-indigo-800 pb-2">Appointment Date</label>
  <input type="date" name="appointment_date" required
    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
</div>
        </div>
        <!-- Row 2 -->
        <div class="flex flex-col md:flex-row gap-4">
        <div class="flex flex-col w-full">
  <label for="appointment_time" class="text-indigo-800 pb-2">Appointment Time</label>
  <input type="time" name="appointment_time" required
    class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
</div>
        </div>
        <!-- Row 3 -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex flex-col w-full">
            <label for="appointment_notes" class="text-indigo-800 pb-2">Appointment Notes</label>
            <textarea rows="" cols="" type="text" name="appointment_notes" placeholder="Doctor's notes" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full"></textarea>
          </div>
        </div>
        <!-- Buttons -->
        <div class="flex flex-col md:flex-row gap-4 pt-4">
          <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-500 w-full md:w-32">
            Save
          </button>
          <button type="reset" class="bg-gray-600 text-white px-6 py-2 rounded hover:bg-gray-500 w-full md:w-32">
            Reset
          </button>
        </div>
      </form>
    </div>
    <button onclick="toggleModal()" class="absolute top-2 right-4 text-gray-500 hover:text-gray-700 text-3xl">&times;</button>
  </div>
</div>
<script>
  function toggleModal() {
    const modal = document.getElementById('appointmentModal');
    modal.classList.toggle('hidden');
  }
</script>



<!-- View Appointment Modal -->
<div id="viewAppointmentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-[#2a2185]">Appointment Details</h2>
            <button onclick="closeViewAppointmentModal()" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700">Status</label>
                <div class="mt-1">
                    <span id="statusBadge" class="px-2 py-1 rounded-full text-sm"></span>
                </div>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment ID</label>
                <input type="text" id="viewAppointmentId" readonly 
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Patient Name</label>
                <input type="text" id="viewPatientName" readonly 
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Date</label>
                <input type="text" id="viewAppointmentDate" readonly 
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Time</label>
                <input type="text" id="viewAppointmentTime" readonly 
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 bg-gray-100 focus:outline-none">
            </div>
            <div class="flex justify-end gap-4">
                <button onclick="closeViewAppointmentModal()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                    Close
                </button>
                <button id="completeAppointmentBtn" onclick="openCompleteConfirmationModal()" 
                    class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 hidden">
                    Complete Appointment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Complete Confirmation Modal -->
<div id="completeConfirmationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-[#2a2185]">Confirm Completion</h2>
            <button onclick="closeCompleteConfirmationModal()" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <p class="mb-4">Are you sure you want to mark this appointment as completed?</p>
        <div class="flex justify-end gap-4">
            <button onclick="closeCompleteConfirmationModal()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                Cancel
            </button>
            <button id="confirmCompleteButton" class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700">
                Complete
            </button>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div id="deleteConfirmationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-[#2a2185]">Confirm Delete</h2>
            <button onclick="closeDeleteConfirmationModal()" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <p class="mb-4">Are you sure you want to remove this appointment?</p>
        <div class="flex justify-end gap-4">
            <button onclick="closeDeleteConfirmationModal()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                Cancel
            </button>
            <button id="confirmDeleteButton" class="bg-red-600 text-white px-4 py-2 rounded-md hover:bg-red-700">
                Delete
            </button>
        </div>
    </div>
</div>

<script>
function openViewAppointmentModal(appointmentId, patientName, appointmentDate, appointmentTime, status) {
    document.getElementById('viewAppointmentId').value = appointmentId;
    document.getElementById('viewPatientName').value = patientName;
    document.getElementById('viewAppointmentDate').value = formatDate(appointmentDate);
    document.getElementById('viewAppointmentTime').value = formatTime(appointmentTime);
    
    const statusBadge = document.getElementById('statusBadge');
    statusBadge.textContent = status;
    statusBadge.className = 'px-2 py-1 rounded-full text-sm ' + 
        (status.toLowerCase() === 'completed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800');
    
    // Show/hide complete button based on status
    const completeButton = document.getElementById('completeAppointmentBtn');
    if (status.toLowerCase() === 'pending') {
        completeButton.classList.remove('hidden');
        completeButton.setAttribute('data-appointment-id', appointmentId);
    } else {
        completeButton.classList.add('hidden');
    }
    
    const modal = document.getElementById('viewAppointmentModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function openCompleteConfirmationModal() {
    const appointmentId = document.getElementById('completeAppointmentBtn').getAttribute('data-appointment-id');
    const modal = document.getElementById('completeConfirmationModal');
    const confirmButton = document.getElementById('confirmCompleteButton');
    
    confirmButton.onclick = function() {
        window.location.href = `appointment_management.php?complete=${appointmentId}`;
    };
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    closeViewAppointmentModal();
}

function closeViewAppointmentModal() {
    const modal = document.getElementById('viewAppointmentModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function closeCompleteConfirmationModal() {
    const modal = document.getElementById('completeConfirmationModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function formatDate(dateString) {
    const date = new Date(dateString);
    return date.toLocaleDateString('en-US', { 
        day: 'numeric', 
        month: 'short', 
        year: 'numeric' 
    });
}

function formatTime(timeString) {
    const [hours, minutes] = timeString.split(':');
    const date = new Date();
    date.setHours(hours, minutes);
    return date.toLocaleTimeString('en-US', { 
        hour: '2-digit', 
        minute: '2-digit' 
    });
}

function openDeleteConfirmationModal(appointmentId) {
    const modal = document.getElementById('deleteConfirmationModal');
    const confirmButton = document.getElementById('confirmDeleteButton');
    
    confirmButton.onclick = function() {
        window.location.href = `appointment_management.php?delete=${appointmentId}`;
    };
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteConfirmationModal() {
    const modal = document.getElementById('deleteConfirmationModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}
</script>

    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
