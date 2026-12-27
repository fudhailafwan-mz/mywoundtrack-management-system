<?php
session_start();  // Start the session
include '../connect.php';  // Include database connection

// Check if the user is an admin (i.e., check if role is set and equals 'administrator')
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    // If not an admin, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as an administrator to access this page.";
    header("Location: ../pages/login.php");
    exit();
}

// Handle delete operation
if (isset($_GET['delete'])) {
    $doctor_id = $conn->real_escape_string($_GET['delete']);
    
    // Start transaction
    $conn->begin_transaction();
    
    try {
        // Delete from patient_doctor table first (due to foreign key constraints)
        $stmt = $conn->prepare("DELETE FROM patient_doctor WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Delete from appointment table
        $stmt = $conn->prepare("DELETE FROM appointment WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Delete from wound_care_plan table
        $stmt = $conn->prepare("DELETE FROM wound_care_plan WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Delete from medical_record table
        $stmt = $conn->prepare("DELETE FROM medical_record WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Finally delete the doctor
        $stmt = $conn->prepare("DELETE FROM doctor WHERE doctor_id = ?");
        $stmt->bind_param("i", $doctor_id);
        $stmt->execute();
        
        // Commit transaction
        $conn->commit();
    } catch (Exception $e) {
        // Rollback transaction on error
        $conn->rollback();
        $_SESSION['error_message'] = "Error deleting doctor: " . $e->getMessage();
    }
    
    // Redirect to prevent form resubmission
    header("Location: doctor-management.php");
    exit();
}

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
      $title = "Doctor Management";
      $navigator = "Doctors";
      $userDetails = ['name' => 'Admin', 'description' => 'Administrator'];
      include '../header.php';
    ?>

        <!-- Search Panel -->
        <div class="flex flex-col w-full rounded bg-white p-6 mb-6 shadow-lg">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4 mb-6">
        <h2 class="text-xl font-semibold text-[#2a2185]">Panel Carian</h2>
    </div>
    <form method="GET" class="flex flex-col gap-4 mb-4">
        <!-- Inputs -->
        <div class="flex flex-col sm:flex-row gap-4 w-full">
            <input type="text" name="searchdoctor_id" placeholder="Doctor ID" value="<?php echo isset($_GET['searchdoctor_id']) ? htmlspecialchars($_GET['searchdoctor_id']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="searchdoctor_name" placeholder="Doctor Name" value="<?php echo isset($_GET['searchdoctor_name']) ? htmlspecialchars($_GET['searchdoctor_name']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="searchdoctor_phone" placeholder="Doctor's Phone Number" value="<?php echo isset($_GET['searchdoctor_phone']) ? htmlspecialchars($_GET['searchdoctor_phone']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
            <input type="text" name="searchdoctor_ic" placeholder="Doctor's IC Number" value="<?php echo isset($_GET['searchdoctor_ic']) ? htmlspecialchars($_GET['searchdoctor_ic']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md">
                Search
            </button>
            <a href="doctor-management.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center">
                Reset
            </a>
        </div>
    </form>
</div>

    <!-- Doctor Table -->
<div class="bg-white p-6 rounded-lg shadow-md mb-6">
  <!-- Sticky Add Button -->
  <div class="sticky top-0 z-30 bg-white py-2">
    <button onClick="toggleModal()" class="bg-blue-600 rounded border px-4 py-2 text-white hover:bg-blue-400 transition-all duration-200 ease-out">
      New Doctor
    </button>
  </div>

  <!-- Scrollable X-Axis Wrapper -->
  <div class="overflow-x-auto">
    <div class="h-[400px] overflow-y-auto">
      <table class="min-w-full border-collapse table-auto">
        <thead class="bg-blue-800 text-white sticky top-0 z-10 text-sm">
          <tr>
            <th class="px-6 py-3 text-left">Doctor ID</th>
            <th class="px-6 py-3 text-left">Name</th>
            <th class="px-6 py-3 text-left">Phone Number</th>
            <th class="px-6 py-3 text-left">Specialization</th>
            <th class="px-6 py-3 text-left">Identification Number</th>
            <th class="px-6 py-3 text-left">Action</th>
          </tr>
        </thead>
        <tbody class="bg-white divide-y divide-gray-200 text-sm">
          <?php 
          $searchdoctor_id = isset($_GET['searchdoctor_id']) ? $conn->real_escape_string($_GET['searchdoctor_id']) : '';
          $searchdoctor_name = isset($_GET['searchdoctor_name']) ? $conn->real_escape_string($_GET['searchdoctor_name']) : '';
          $searchdoctor_phone = isset($_GET['searchdoctor_phone']) ? $conn->real_escape_string($_GET['searchdoctor_phone']) : '';
          $searchdoctor_ic = isset($_GET['searchdoctor_ic']) ? $conn->real_escape_string($_GET['searchdoctor_ic']) : '';

          $query = "SELECT * FROM doctor WHERE 1=1";
          $params = [];
          $types = "";
          if (!empty($searchdoctor_id)) {
            $query .= " AND doctor_id LIKE ?";
            $params[] = "%$searchdoctor_id%";
            $types .= "s";
          }
          if (!empty($searchdoctor_name)) {
            $query .= " AND doctor_name LIKE ?";
            $params[] = "%$searchdoctor_name%";
            $types .= "s";
          }
          if (!empty($searchdoctor_phone)) {
            $query .= " AND phone_number LIKE ?";
            $params[] = "%$searchdoctor_phone%";
            $types .= "s";
          }
          if (!empty($searchdoctor_ic)) {
            $query .= " AND ic LIKE ?";
            $params[] = "%$searchdoctor_ic%";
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
                  echo "<td class='px-6 py-3'>" . htmlspecialchars($row['doctor_id']) . "</td>";
                  echo "<td class='px-6 py-3'>" . htmlspecialchars($row['doctor_name']) . "</td>";
                  echo "<td class='px-6 py-3'>" . htmlspecialchars($row['phone_number']) . "</td>";
                  echo "<td class='px-6 py-3'>" . ucwords(str_replace('_', ' ', $row['specialization'])) . "</td>";
                  echo "<td class='px-6 py-3'>" . htmlspecialchars($row['ic']) . "</td>";
                  echo "<td class='px-6 py-3 flex gap-2'>
                          <button onclick='openDoctorModal(" . json_encode($row) . ")' 
                              class='bg-blue-600 text-white w-auto h-9 px-4 flex items-center justify-center rounded-md hover:bg-blue-700 transition mr-2'>
                              More
                          </button>
                          <button onclick='openDeleteModal(" . $row['doctor_id'] . ")' 
                              class='bg-red-600 text-white w-9 h-9 flex items-center justify-center rounded-md hover:bg-red-700 transition'>
                              <span class='material-symbols-outlined text-[20px]'>delete</span>
                          </button>
                      </td>";
                  echo "</tr>";
              }
          } else {
              echo "<tr><td colspan='6' class='justify-center items-center text-center h-[400px] text-gray-500'>No doctor found.</td></tr>";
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


<!-- Delete Confirmation Modal -->
<div id="deleteModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden p-4">
  <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-md">
    <div class="flex justify-between items-center mb-4">
      <h2 class="text-xl font-semibold text-[#2a2185]">Confirm Delete</h2>
      <button onclick="closeDeleteModal()" class="text-gray-500 hover:text-gray-700">
        <span class="material-symbols-outlined">close</span>
      </button>
    </div>
    <p class="text-gray-600 mb-6">Are you sure you want to delete this doctor and all their appointments?</p>
    <div class="flex justify-end gap-4">
      <button onclick="closeDeleteModal()" class="bg-gray-600 text-white px-4 py-2 rounded hover:bg-gray-500">
        Cancel
      </button>
      <a id="confirmDeleteBtn" href="#" class="bg-red-600 text-white px-4 py-2 rounded hover:bg-red-500">
        Delete
      </a>
    </div>
  </div>
</div>

<!-- Add Doctor Modal -->
<div id="doctorModal" class="fixed inset-0 bg-black bg-opacity-40 flex items-center justify-center z-50 hidden p-4">
  <!-- Modal Box -->
  <div class="bg-white p-6 rounded-xl shadow-lg w-full max-w-2xl max-h-[90vh] relative overflow-hidden">
    <h2 class="text-2xl font-semibold mb-6 text-center">New Doctor</h2>

    <!-- Form Container (scrollable) -->
    <div class="overflow-y-auto max-h-[70vh] px-2">
      <form action="admin_process.php" method="POST" class="space-y-6">
        <input type="hidden" name="action" value="add_doctor">
        <!-- Row 1 -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex flex-col w-full">
            <label for="doctor_registration" class="text-indigo-800 pb-2">Registration Number</label>
            <input type="text" name="doctor_registration" placeholder="Doctor Registration Number" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
          </div>
          <div class="flex flex-col w-full">
            <label for="doctor_name" class="text-indigo-800 pb-2">Name</label>
            <input type="text" name="doctor_name" placeholder="Fullname" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
          </div>
        </div>

        <!-- Row 2 -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex flex-col w-full">
            <label for="doctor_nric" class="text-indigo-800 pb-2">NRIC Number</label>
            <input type="text" name="doctor_nric" placeholder="Identification Number" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
          </div>
          <div class="flex flex-col w-full">
            <label for="doctor_phone" class="text-indigo-800 pb-2">Phone Number</label>
            <input type="text" name="doctor_phone" placeholder="Phone Number" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
          </div>
        </div>

        <!-- Row 3 -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex flex-col w-full">
            <label for="doctor_specialization" class="text-indigo-800 pb-2">Specialization</label>
            <select name="doctor_specialization" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
              <option value="">Select Specialization</option>
              <option value="general_practitioner">General Practitioner</option>
              <option value="dermatologist">Dermatologist</option>
              <option value="surgeon">Surgeon</option>
              <option value="podiatrist">Podiatrist</option>
            </select>
          </div>
          <div class="flex flex-col w-full">
            <label for="doctor_gender" class="text-indigo-800 pb-2">Gender</label>
            <input type="text" name="doctor_gender" id="doctor_gender" readonly
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full bg-gray-100">
          </div>
        </div>

        <!-- Row 4 -->
        <div class="flex flex-col md:flex-row gap-4">
          <div class="flex flex-col w-full">
            <label for="doctor_address" class="text-indigo-800 pb-2">Address</label>
            <input type="text" name="doctor_address" placeholder="Address" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
          </div>
          <div class="flex flex-col w-full">
            <label for="doctor_dob" class="text-indigo-800 pb-2">Date of Birth</label>
            <input type="date" name="doctor_dob" required
              class="border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 w-full">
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

    <!-- Close Button -->
    <button onclick="toggleModal()" class="absolute top-2 right-4 text-gray-500 hover:text-gray-700 text-3xl">&times;</button>
  </div>
</div>

<!-- View Doctor Modal -->
<div id="viewDoctorModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-[#2a2185]">Doctor Details</h2>
            <button onclick="closeDoctorModal()" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div id="doctorDetails" class="space-y-4">
            <!-- Doctor details will be populated here -->
        </div>
    </div>
</div>

<script>
  function toggleModal() {
    const modal = document.getElementById('doctorModal');
    modal.classList.toggle('hidden');
  }

  // Function to determine gender from NRIC
  function determineGenderFromNRIC(nric) {
    const lastDigit = parseInt(nric.slice(-1));
    return lastDigit % 2 === 1 ? 'male' : 'female';
  }

  // Add event listener to NRIC input
  document.querySelector('input[name="doctor_nric"]').addEventListener('input', function(e) {
    const nric = e.target.value;
    if (nric.length >= 12) { // Assuming NRIC is 12 digits
      const gender = determineGenderFromNRIC(nric);
      document.getElementById('doctor_gender').value = gender.charAt(0).toUpperCase() + gender.slice(1);
    }
  });

  // Modify form submission to include default password
  document.querySelector('form').addEventListener('submit', function(e) {
    // Add hidden input for default password
    const passwordInput = document.createElement('input');
    passwordInput.type = 'hidden';
    passwordInput.name = 'doctor_password';
    passwordInput.value = 'abc123';
    this.appendChild(passwordInput);
  });

  function openDoctorModal(doctorData) {
    const modal = document.getElementById('viewDoctorModal');
    const detailsContainer = document.getElementById('doctorDetails');
    
    // Format the doctor details
    const details = `
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="block text-gray-600">Doctor ID</label>
                <input type="text" value="${doctorData.doctor_id || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Name</label>
                <input type="text" value="${doctorData.doctor_name || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Phone Number</label>
                <input type="text" value="${doctorData.phone_number || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">IC Number</label>
                <input type="text" value="${doctorData.ic || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Specialization</label>
                <input type="text" value="${doctorData.specialization ? doctorData.specialization.charAt(0).toUpperCase() + doctorData.specialization.slice(1).replace('_', ' ') : 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Gender</label>
                <input type="text" value="${doctorData.gender ? doctorData.gender.charAt(0).toUpperCase() + doctorData.gender.slice(1) : 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Address</label>
                <input type="text" value="${doctorData.address || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Date of Birth</label>
                <input type="text" value="${doctorData.date_of_birth ? new Date(doctorData.date_of_birth).toLocaleDateString() : 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
        </div>
    `;
    
    detailsContainer.innerHTML = details;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function closeDoctorModal() {
    const modal = document.getElementById('viewDoctorModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }

  // Close modal when clicking outside
  document.getElementById('viewDoctorModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closeDoctorModal();
    }
  });

  // Delete Modal Functions
  function openDeleteModal(doctorId) {
    const modal = document.getElementById('deleteModal');
    const deleteBtn = document.getElementById('confirmDeleteBtn');
    deleteBtn.href = `doctor-management.php?delete=${doctorId}`;
    modal.classList.remove('hidden');
  }

  function closeDeleteModal() {
    const modal = document.getElementById('deleteModal');
    modal.classList.add('hidden');
  }

  // Close delete modal when clicking outside
  document.getElementById('deleteModal').addEventListener('click', function(e) {
    if (e.target === this) {
      closeDeleteModal();
    }
  });

  // Display success/error messages using Toastify
  <?php if (isset($_SESSION['success_message'])): ?>
    Toastify({
      text: "<?php echo $_SESSION['success_message']; ?>",
      duration: 3000,
      close: true,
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
      close: true,
      gravity: "top",
      position: "right",
      backgroundColor: "linear-gradient(to right, #ff416c, #ff4b2b)",
      stopOnFocus: true
    }).showToast();
    <?php unset($_SESSION['error_message']); ?>
  <?php endif; ?>
</script>
    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>

</html>
