<?php
session_start();

// Check if user is logged in and has 'patient' role
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    header("Location: ../pages/login.php");
    exit();
}

include '../connect.php';

// Get the patient's name
$stmt = $conn->prepare("SELECT patient_name FROM patient WHERE patient_id = ?");
$stmt->bind_param("i", $_SESSION['user_id']);
$stmt->execute();
$result = $stmt->get_result();

if ($row = $result->fetch_assoc()) {
    $patientName = $row['patient_name'];
} else {
    $patientName = "Unknown Patient";
}

// Build query and search filters
$search_values = [];
$query_appointments = "
    SELECT 
        a.appointment_id, 
        a.patient_id, 
        p.patient_name,
        d.doctor_name,
        a.appointment_date, 
        a.appointment_time, 
        a.status 
    FROM 
        appointment a 
    INNER JOIN 
        patient p ON a.patient_id = p.patient_id
    INNER JOIN
        doctor d ON a.doctor_id = d.doctor_id
    WHERE 
        a.patient_id = ?
";
$search_values[] = $_SESSION['user_id'];

if (!empty($_GET['searchAppointment_id'])) {
    $query_appointments .= " AND a.appointment_id LIKE ?";
    $search_values[] = "%" . $_GET['searchAppointment_id'] . "%";
}
if (!empty($_GET['searchAppointment_date'])) {
    $query_appointments .= " AND a.appointment_date LIKE ?";
    $search_values[] = "%" . $_GET['searchAppointment_date'] . "%";
}
if (!empty($_GET['searchAppointment_status'])) {
    $query_appointments .= " AND a.status LIKE ?";
    $search_values[] = "%" . $_GET['searchAppointment_status'] . "%";
}

// Prepare and bind
$stmt = $conn->prepare($query_appointments);
$types = str_repeat('s', count($search_values));
$stmt->bind_param($types, ...$search_values);
$stmt->execute();
$result_appointments = $stmt->get_result();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Appointment Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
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
  // Page Header
  $title = "Appointment Overview";
  $navigator = "Patients";
  $userDetails = [
    'name' => $patientName,
    'description' => 'Patient'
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
                <input type="text" name="searchAppointment_id" placeholder="Appointment ID" value="<?php echo isset($_GET['searchAppointment_id']) ? htmlspecialchars($_GET['searchAppointment_id']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                <input type="text" name="searchAppointment_date" placeholder="Appointment Date" value="<?php echo isset($_GET['searchAppointment_date']) ? htmlspecialchars($_GET['searchAppointment_date']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                <input type="text" name="searchAppointment_status" placeholder="Appointment Status" value="<?php echo isset($_GET['searchAppointment_status']) ? htmlspecialchars($_GET['searchAppointment_status']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
              </div>
              <div class="flex flex-col sm:flex-row gap-4 mt-4">
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md mt-4 sm:mt-0">Search</button>
                <a href="index.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center">Reset</a>
              </div>
            </form>
          </div>
          
          <div class="bg-white p-6 rounded-2xl shadow-lg mb-6">
    <div class="overflow-x-auto">
        <div class="h-[450px] overflow-y-auto">
            <table class="w-full border-collapse">
                <thead class="bg-blue-800 text-white sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 text-left">Appointment ID</th>
                        <th class="px-4 py-3 text-left">Patient ID</th>
                        <th class="px-4 py-3 text-left">Patient Name</th>
                        <th class="px-4 py-3 text-left">Doctor Name</th>
                        <th class="px-4 py-3 text-left">Appointment Date</th>
                        <th class="px-4 py-3 text-left">Appointment Time</th>
                        <th class="px-4 py-3 text-left">Status</th>
                        <th class="px-4 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if ($result_appointments && $result_appointments->num_rows > 0): ?>
                        <?php while ($row = $result_appointments->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-200">
                                <td class="py-3 px-4"><?= htmlspecialchars($row['appointment_id']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['patient_id']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['doctor_name']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['appointment_date']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['appointment_time']) ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded-full text-sm <?= getStatusColor($row['status']) ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                
                                <td class="py-3 px-4">
                                    <button onclick="openViewAppointmentModal(<?= htmlspecialchars($row['appointment_id']) ?>, '<?= htmlspecialchars($row['patient_name']) ?>', '<?= htmlspecialchars($row['doctor_name']) ?>', '<?= htmlspecialchars($row['appointment_date']) ?>', '<?= htmlspecialchars($row['appointment_time']) ?>', '<?= htmlspecialchars($row['status']) ?>')" 
                                        class="bg-blue-600 text-white w-auto h-9 px-4 flex items-center justify-center rounded-md hover:bg-blue-700 transition">
                                        More
                                    </button>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8" class="justify-center items-center text-center h-[400px] text-gray-500">No appointments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


      <?php include '../pages/footer.php'; ?>
    </div>

    <?php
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

    // Display any success or error messages
    if (isset($_SESSION['success_message'])) {
        echo "<script>
            Toastify({
                text: '" . $_SESSION['success_message'] . "',
                duration: 3000,
                gravity: 'top',
                position: 'right',
                backgroundColor: 'linear-gradient(to right, #00b09b, #96c93d)',
                stopOnFocus: true
            }).showToast();
        </script>";
        unset($_SESSION['success_message']);
    }

    if (isset($_SESSION['error_message'])) {
        echo "<script>
            Toastify({
                text: '" . $_SESSION['error_message'] . "',
                duration: 3000,
                gravity: 'top',
                position: 'right',
                backgroundColor: 'linear-gradient(to right, #ff416c, #ff4b2b)',
                stopOnFocus: true
            }).showToast();
        </script>";
        unset($_SESSION['error_message']);
    }
    ?>

    <script>
        function openViewAppointmentModal(appointmentId, patientName, doctorName, appointmentDate, appointmentTime, status) {
            // Set the values in the modal
            document.getElementById('viewAppointmentId').value = appointmentId;
            document.getElementById('viewPatientName').value = patientName;
            document.getElementById('viewDoctorName').value = doctorName;
            document.getElementById('viewAppointmentDate').value = formatDate(appointmentDate);
            document.getElementById('viewAppointmentTime').value = formatTime(appointmentTime);
            
            // Set status with appropriate color
            const statusBadge = document.getElementById('statusBadge');
            statusBadge.textContent = status;
            statusBadge.className = 'px-2 py-1 rounded-full text-sm ' + getStatusColor(status);
            
            // Show the modal
            const modal = document.getElementById('viewAppointmentModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function closeViewAppointmentModal() {
            const modal = document.getElementById('viewAppointmentModal');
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

        function getStatusColor(status) {
            switch (status.toLowerCase()) {
                case 'pending':
                    return 'bg-yellow-100 text-yellow-800';
                case 'completed':
                    return 'bg-green-100 text-green-800';
                default:
                    return 'bg-gray-100 text-gray-800';
            }
        }

        // Check if this is the first visit in this session
        if (!sessionStorage.getItem('welcomeShown')) {
            Toastify({
                text: "Welcome back, <?php echo $patientName; ?>!",
                duration: 3000,
                gravity: "top",
                position: "right",
                backgroundColor: "linear-gradient(to right, #00b09b, #96c93d)",
                stopOnFocus: true
            }).showToast();
            
            // Set flag to indicate welcome message has been shown
            sessionStorage.setItem('welcomeShown', 'true');
        }
    </script>

<!-- View Appointment Modal -->
<div id="viewAppointmentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-[#2a2185]">Appointment Details</h2>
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
                <label class="block text-sm font-medium text-gray-700">Doctor Name</label>
                <input type="text" id="viewDoctorName" readonly 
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
            </div>
        </div>
    </div>
</div>

<script src="../assets/js/main.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
