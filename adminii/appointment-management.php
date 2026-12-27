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

// Handle delete operation
if (isset($_GET['delete'])) {
    $appointment_id = $conn->real_escape_string($_GET['delete']);
    
    $stmt = $conn->prepare("DELETE FROM appointment WHERE appointment_id = ?");
    $stmt->bind_param("i", $appointment_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "Appointment deleted successfully.";
    } else {
        $_SESSION['error_message'] = "Error deleting appointment: " . $stmt->error;
    }
    
    header("Location: appointment-management.php");
    exit();
}

// Display success/error messages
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
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <script src="https://cdn.tailwindcss.com"></script>
  <!-- Toastify CSS -->
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <!-- Toastify JS -->
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
  <title>Appointment Management</title>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Poppins', sans-serif;
    }
    /* Toastify Customization */
    .toastify {
      padding: 12px 20px;
      color: #fff;
      display: inline-block;
      box-shadow: 0 3px 6px -1px rgba(0, 0, 0, 0.12), 0 10px 36px -4px rgba(77, 96, 232, 0.3);
      background: -webkit-linear-gradient(315deg, #73a5ff, #5477f5);
      background: linear-gradient(315deg, #73a5ff, #5477f5);
      position: fixed;
      z-index: 1000;
      max-width: calc(50% - 20px);
      border-radius: 0.5rem;
    }
    .toastify.on {
      opacity: 1;
    }
    .toast-close {
      opacity: 0.4;
      padding: 0 5px;
    }
    .toastify-right {
      right: 15px;
    }
    .toastify-left {
      left: 15px;
    }
    .toastify-top {
      top: -150px;
    }
    .toastify-bottom {
      bottom: -150px;
    }
    .toastify-rounded {
      border-radius: 25px;
    }
    .toastify-avatar {
      width: 1.5em;
      height: 1.5em;
      margin: -7px 5px;
      border-radius: 2px;
    }
    .toastify-center {
      margin-left: auto;
      margin-right: auto;
      left: auto;
      right: auto;
    }
    @media only screen and (max-width: 360px) {
      .toastify-right, .toastify-left {
        margin-left: auto;
        margin-right: auto;
        left: auto;
        right: auto;
        max-width: fit-content;
      }
    }
  </style>
</head>
<body class="bg-gray-100 max-h-screen flex-1 md:pl-64 pt-2 px-4">

<?php include 'navbar.php'; ?>

<div class="flex-1 sm:px-8 w-full">

<?php
$title = "Appointment Management";
$navigator = "Appointments";
$userDetails = ['name' => 'Admin', 'description' => 'Administrator'];
include '../header.php';

$search_query = [];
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
";

// Prepare the search query
if (isset($_GET['searchAppointment_id']) && !empty($_GET['searchAppointment_id'])) {
    $search_query[] = "a.appointment_id LIKE ?";
    $search_values[] = "%" . $_GET['searchAppointment_id'] . "%";
}

if (isset($_GET['searchPatient_name']) && !empty($_GET['searchPatient_name'])) {
    $search_query[] = "LOWER(p.patient_name) LIKE LOWER(?)";
    $search_values[] = "%" . $_GET['searchPatient_name'] . "%";
}

if (isset($_GET['searchDoctor_name']) && !empty($_GET['searchDoctor_name'])) {
    $search_query[] = "LOWER(d.doctor_name) LIKE LOWER(?)";
    $search_values[] = "%" . $_GET['searchDoctor_name'] . "%";
}

if (isset($_GET['searchAppointment_date']) && !empty($_GET['searchAppointment_date'])) {
    $search_query[] = "DATE(a.appointment_date) = ?";
    $search_values[] = $_GET['searchAppointment_date'];
}

if (isset($_GET['searchAppointment_status']) && !empty($_GET['searchAppointment_status'])) {
    $search_query[] = "LOWER(a.status) = LOWER(?)";
    $search_values[] = $_GET['searchAppointment_status'];
}

if (count($search_query) > 0) {
    $query_appointments .= " WHERE " . implode(' AND ', $search_query);
}

$stmt = $conn->prepare($query_appointments);

// Bind parameters dynamically based on the search fields
if (count($search_values) > 0) {
    $stmt->bind_param(str_repeat('s', count($search_values)), ...$search_values);
}

$stmt->execute();
$result_appointments = $stmt->get_result();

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

          <!-- Search Panel -->
          <div class="flex flex-col w-full rounded bg-white p-6 mb-6 shadow-lg">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-semibold text-[#2a2185]">Search Panel</h2>
    </div>
    <form method="GET" class="flex flex-col gap-4 mb-4">
        <!-- Inputs -->
        <div class="flex flex-col sm:flex-row gap-4 w-full">
            <input type="text" name="searchAppointment_id" placeholder="Appointment ID" 
                value="<?php echo isset($_GET['searchAppointment_id']) ? htmlspecialchars($_GET['searchAppointment_id']) : ''; ?>" 
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <input type="text" name="searchPatient_name" placeholder="Patient Name" 
                value="<?php echo isset($_GET['searchPatient_name']) ? htmlspecialchars($_GET['searchPatient_name']) : ''; ?>" 
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <input type="text" name="searchDoctor_name" placeholder="Doctor Name" 
                value="<?php echo isset($_GET['searchDoctor_name']) ? htmlspecialchars($_GET['searchDoctor_name']) : ''; ?>" 
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <input type="date" name="searchAppointment_date" placeholder="Appointment Date" 
                value="<?php echo isset($_GET['searchAppointment_date']) ? htmlspecialchars($_GET['searchAppointment_date']) : ''; ?>" 
                class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <select name="searchAppointment_status" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                <option value="">All Status</option>
                <option value="pending" <?php echo (isset($_GET['searchAppointment_status']) && $_GET['searchAppointment_status'] == 'pending') ? 'selected' : ''; ?>>Pending</option>
                <option value="completed" <?php echo (isset($_GET['searchAppointment_status']) && $_GET['searchAppointment_status'] == 'completed') ? 'selected' : ''; ?>>Completed</option>
            </select>
        </div>
        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md hover:bg-blue-700 transition">
                Search
            </button>
            <a href="appointment-management.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center hover:bg-gray-700 transition">
                Reset
            </a>
        </div>
    </form>
</div>
          
          <div class="bg-white p-6 rounded-2xl shadow-lg mb-6">
            <!-- Sticky Add Button -->
  <div class="sticky top-0 z-30 bg-white py-2">
    <button onclick="openAssignDoctorModal()" class="bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out">
        Set Appointment
    </button>
  </div>
    <div class="overflow-x-auto">
        <div class="h-[450px] overflow-y-auto">
            <table class="w-full border-collapse">
                <thead class="bg-blue-800 text-white sticky top-0 z-10">
                    <tr>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Appointment ID</th>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Patient Name</th>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Doctor Name</th>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Appointment Date</th>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Appointment Time</th>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Status</th>
                        <th class="px-4 py-3 text-left sticky top-0 bg-blue-800">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    <?php if ($result_appointments && $result_appointments->num_rows > 0): ?>
                        <?php while ($row = $result_appointments->fetch_assoc()): ?>
                            <tr class="hover:bg-gray-200">
                                <td class="py-3 px-4"><?= htmlspecialchars($row['appointment_id']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['patient_name']) ?></td>
                                <td class="py-3 px-4"><?= htmlspecialchars($row['doctor_name']) ?></td>
                                <td class="py-3 px-4"><?= date('d M Y', strtotime($row['appointment_date'])) ?></td>
                                <td class="py-3 px-4"><?= date('h:i A', strtotime($row['appointment_time'])) ?></td>
                                <td class="py-3 px-4">
                                    <span class="px-2 py-1 rounded-full text-sm <?= getStatusColor($row['status']) ?>">
                                        <?= htmlspecialchars($row['status']) ?>
                                    </span>
                                </td>
                                <td class="py-3 px-4">
                                    <div class="flex gap-2">
                                        <button onclick="openViewAppointmentModal(<?= htmlspecialchars($row['appointment_id']) ?>, '<?= htmlspecialchars($row['patient_name']) ?>', '<?= htmlspecialchars($row['doctor_name']) ?>', '<?= htmlspecialchars($row['appointment_date']) ?>', '<?= htmlspecialchars($row['appointment_time']) ?>', '<?= htmlspecialchars($row['status']) ?>')" 
                                                class="bg-blue-600 text-white w-auto h-9 px-4 flex items-center justify-center rounded-md hover:bg-blue-700 transition">
                                            More
                                        </button>
                                        <a href="appointment-management.php?delete=<?= $row['appointment_id'] ?>" 
                                            onclick="return confirmDelete(<?= $row['appointment_id'] ?>);"
                                            class="bg-red-600 text-white w-9 h-9 flex items-center justify-center rounded-md hover:bg-red-700 transition">
                                            <span class="material-symbols-outlined">delete</span>
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="justify-center items-center text-center h-[400px] text-gray-500">No appointments found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Assign Doctor Modal -->
<div id="assignDoctorModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999]">
    <div class="bg-white p-6 rounded-2xl shadow-lg w-full max-w-md">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-xl font-semibold text-[#2a2185]">Assign Doctor to Patient</h2>
            <button onclick="closeAssignDoctorModal()" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <form action="admin_process.php" method="POST" class="space-y-4" onsubmit="return validateAssignDoctorForm()">
            <input type="hidden" name="action" value="assign_doctor">
            <div>
                <label class="block text-sm font-medium text-gray-700">Patient</label>
                <select name="patient_id" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">Select Patient</option>
                    <?php
                    $query_patients = "SELECT patient_id, patient_name FROM patient ORDER BY patient_name";
                    $result_patients = $conn->query($query_patients);
                    while ($patient = $result_patients->fetch_assoc()) {
                        echo "<option value='{$patient['patient_id']}'>{$patient['patient_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Doctor</label>
                <select name="doctor_id" required class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
                    <option value="">Select Doctor</option>
                    <?php
                    $query_doctors = "SELECT doctor_id, doctor_name FROM doctor ORDER BY doctor_name";
                    $result_doctors = $conn->query($query_doctors);
                    while ($doctor = $result_doctors->fetch_assoc()) {
                        echo "<option value='{$doctor['doctor_id']}'>{$doctor['doctor_name']}</option>";
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Date</label>
                <input type="date" name="appointment_date" required 
                    min="<?php echo date('Y-m-d'); ?>" 
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700">Appointment Time</label>
                <input type="time" name="appointment_time" required 
                    class="mt-1 block w-full border border-gray-300 rounded-md px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            </div>
            <div class="flex justify-end gap-4">
                <button type="button" onclick="closeAssignDoctorModal()" class="bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600">
                    Cancel
                </button>
                <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700">
                    Assign Doctor
                </button>
            </div>
        </form>
    </div>
</div>

<!-- View Appointment Modal -->
<div id="viewAppointmentModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999]">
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
                <button id="completeButton" onclick="completeAppointment()" 
                        class="bg-green-600 text-white px-4 py-2 rounded-md hover:bg-green-700 hidden">
                    Complete Appointment
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Confirmation Modal for Delete -->
<div id="deleteConfirmationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999]">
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

<!-- Confirmation Modal for Complete -->
<div id="completeConfirmationModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-[9999]">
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

      <?php include '../pages/footer.php'; ?>
    </div>

<script src="../assets/js/main.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
<script>
function openAssignDoctorModal() {
    const modal = document.getElementById('assignDoctorModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeAssignDoctorModal() {
    const modal = document.getElementById('assignDoctorModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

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
    
    // Show/hide complete button based on status
    const completeButton = document.getElementById('completeButton');
    completeButton.style.display = status.toLowerCase() === 'pending' ? 'block' : 'none';
    
    // Store appointment ID for completion
    completeButton.setAttribute('data-appointment-id', appointmentId);
    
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

function openDeleteConfirmationModal(appointmentId) {
    const modal = document.getElementById('deleteConfirmationModal');
    const confirmButton = document.getElementById('confirmDeleteButton');
    
    confirmButton.onclick = function() {
        Toastify({
            text: "Appointment deleted successfully!",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            style: {
                background: "linear-gradient(to right, #00b09b, #96c93d)",
            }
        }).showToast();
        
        // Add a small delay before redirecting to allow the toast to be visible
        setTimeout(() => {
            window.location.href = `appointment-management.php?delete=${appointmentId}`;
        }, 1000);
    };
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeDeleteConfirmationModal() {
    const modal = document.getElementById('deleteConfirmationModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function openCompleteConfirmationModal(appointmentId) {
    const modal = document.getElementById('completeConfirmationModal');
    const confirmButton = document.getElementById('confirmCompleteButton');
    
    confirmButton.onclick = function() {
        window.location.href = `admin_process.php?action=complete_appointment&id=${appointmentId}`;
    };
    
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closeCompleteConfirmationModal() {
    const modal = document.getElementById('completeConfirmationModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

function confirmDelete(appointmentId) {
    openDeleteConfirmationModal(appointmentId);
    return false;
}

function completeAppointment() {
    const appointmentId = document.getElementById('completeButton').getAttribute('data-appointment-id');
    openCompleteConfirmationModal(appointmentId);
}

function validateAssignDoctorForm() {
    const patientId = document.querySelector('select[name="patient_id"]').value;
    const doctorId = document.querySelector('select[name="doctor_id"]').value;
    const appointmentDate = document.querySelector('input[name="appointment_date"]').value;
    const appointmentTime = document.querySelector('input[name="appointment_time"]').value;

    if (!patientId || !doctorId || !appointmentDate || !appointmentTime) {
        Toastify({
            text: "Please fill in all fields!",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            style: {
                background: "linear-gradient(to right, #4b6cb7, #182848)",
            }
        }).showToast();
        return false;
    }

    // Check if date is not in the past
    const selectedDate = new Date(appointmentDate);
    const today = new Date();
    today.setHours(0, 0, 0, 0);

    if (selectedDate < today) {
        Toastify({
            text: "Appointment date can't be in the past!",
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            style: {
                background: "linear-gradient(to right, #f6d365, #fda085)",
            }
        }).showToast();
        return false;
    }

    return true;
}

// Add success/error message handling
document.addEventListener('DOMContentLoaded', function() {
    <?php if (isset($_SESSION['error_message'])): ?>
        Toastify({
            text: '<?php echo $_SESSION['error_message']; ?>',
            duration: 3000,
            close: true,
            gravity: "top",
            position: "right",
            style: {
                background: "linear-gradient(to right, #ff416c, #ff4b2b)",
            }
        }).showToast();
        <?php unset($_SESSION['error_message']); ?>
    <?php endif; ?>
});
</script>
</body>
</html>
