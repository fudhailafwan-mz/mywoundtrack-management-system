<?php
session_start();  // Start the session

// Check if the user is an admin (i.e., check if role is set and equals 'administrator')
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    // If not an admin, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as an administrator to access this page.";
    header("Location: ../pages/login.php");
    exit();
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Patient Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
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
      include '../connect.php'; 
      $title = "Patient Management";
      $navigator = "Patients";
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
            <input type="text" name="searchpatient_id" placeholder="Patient ID" value="<?php echo isset($_GET['searchpatient_id']) ? htmlspecialchars($_GET['searchpatient_id']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <input type="text" name="searchpatient_name" placeholder="Patient Name" value="<?php echo isset($_GET['searchpatient_name']) ? htmlspecialchars($_GET['searchpatient_name']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <input type="text" name="searchpatient_phone" placeholder="Patient's Phone Number" value="<?php echo isset($_GET['searchpatient_phone']) ? htmlspecialchars($_GET['searchpatient_phone']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
            <input type="text" name="searchpatient_ic" placeholder="Patient's IC Number" value="<?php echo isset($_GET['searchpatient_ic']) ? htmlspecialchars($_GET['searchpatient_ic']) : ''; ?>" class="w-full border border-gray-300 rounded-md px-4 py-2 focus:outline-none focus:ring-2 focus:ring-blue-600">
        </div>
        <!-- Buttons -->
        <div class="flex flex-col sm:flex-row gap-4 mt-4">
            <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-md">
                Search
            </button>
            <a href="patient-management.php" class="bg-gray-600 text-white px-6 py-2 rounded-md text-center">
                Reset
            </a>
        </div>
    </form>
</div>


        <!-- Patient Table -->
<div class="bg-white p-6 rounded-lg shadow-md mb-6">
    <div class="overflow-x-auto">
        <div class="h-[450px] overflow-y-auto">
            <table class="min-w-full border-collapse table-auto">
                <thead class="bg-blue-800 text-white sticky top-0 z-10 text-sm">
                    <tr>
                        <th class="px-6 py-3 text-left">Patient ID</th>
                        <th class="px-6 py-3 text-left">Name</th>
                        <th class="px-6 py-3 text-left">Phone Number</th>
                        <th class="px-6 py-3 text-left">IC Number</th>
                        <th class="px-6 py-3 text-left">Gender</th>
                        <th class="px-6 py-3 text-left">Action</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200 text-sm">
                    <?php 
                    $search_id = isset($_GET['search_id']) ? $conn->real_escape_string($_GET['search_id']) : '';
                    $searchpatient_id = isset($_GET['searchpatient_id']) ? $_GET['searchpatient_id'] : '';
                    $searchpatient_name = isset($_GET['searchpatient_name']) ? $_GET['searchpatient_name'] : '';
                    $searchpatient_phone = isset($_GET['searchpatient_phone']) ? $_GET['searchpatient_phone'] : '';
                    $searchpatient_ic = isset($_GET['searchpatient_ic']) ? $_GET['searchpatient_ic'] : '';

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
                    if (!empty($searchpatient_phone)) {
                        $query .= " AND phone_number LIKE ?";
                        $params[] = "%$searchpatient_phone%";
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
                            echo "<tr class='hover:bg-gray-50'>";
                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['patient_id']) . "</td>";
                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['patient_name']) . "</td>";
                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['phone_number']) . "</td>";
                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['ic']) . "</td>";
                            echo "<td class='px-6 py-3'>" . htmlspecialchars($row['gender']) . "</td>";
                            echo "<td class='flex px-6 py-3'>
                                    <button onclick='openPatientModal(" . json_encode($row) . ")' 
                                       class='bg-blue-600 text-white w-auto h-9 px-4 flex items-center justify-center rounded-md hover:bg-blue-700 transition mr-2'>
                                       More
                                    </button>
                                    <a href='patient-management.php?delete=" . $row['patient_id'] . "' 
                                       onclick=\"return confirm('Are you sure you want to remove this patient and all their appointments?');\"
                                       class='bg-red-600 text-white w-9 h-9 flex items-center justify-center rounded-md hover:bg-red-700 transition'>
                                       <span class='material-symbols-outlined text-[20px]'>delete</span>
                                    </a>
                                  </td>";
                            echo "</tr>";
                        }
                    } else {
                        echo "<tr><td colspan='6' class='justify-center items-center text-center h-[400px] text-gray-500'>No patients found.</td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


<!-- Patient Details Modal -->
<div id="patientModal" class="fixed inset-0 bg-black bg-opacity-50 hidden items-center justify-center z-50">
    <div class="bg-white rounded-lg p-6 max-w-2xl w-full mx-4">
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-semibold text-[#2a2185]">Patient Details</h2>
            <button onclick="closePatientModal()" class="text-gray-500 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>
        <div id="patientDetails" class="space-y-4">
            <!-- Patient details will be populated here -->
        </div>
    </div>
</div>

<script>
function openPatientModal(patientData) {
    const modal = document.getElementById('patientModal');
    const detailsContainer = document.getElementById('patientDetails');
    
    // Format the patient details
    const details = `
        <div class="grid grid-cols-2 gap-4">
            <div class="space-y-2">
                <label class="block text-gray-600">Patient ID</label>
                <input type="text" value="${patientData.patient_id || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Name</label>
                <input type="text" value="${patientData.patient_name || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Phone Number</label>
                <input type="text" value="${patientData.phone_number || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">IC Number</label>
                <input type="text" value="${patientData.ic || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Gender</label>
                <input type="text" value="${patientData.gender ? patientData.gender.charAt(0).toUpperCase() + patientData.gender.slice(1) : 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Age</label>
                <input type="text" value="${patientData.age ? patientData.age + ' years' : 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Race</label>
                <input type="text" value="${patientData.race || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Address</label>
                <input type="text" value="${patientData.address || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
            <div class="space-y-2">
                <label class="block text-gray-600">Occupation</label>
                <input type="text" value="${patientData.occupation || 'Data not found'}" readonly 
                    class="w-full px-3 py-2 border border-gray-300 rounded-md bg-gray-50">
            </div>
        </div>
    `;
    
    detailsContainer.innerHTML = details;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
}

function closePatientModal() {
    const modal = document.getElementById('patientModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
}

// Close modal when clicking outside
document.getElementById('patientModal').addEventListener('click', function(e) {
    if (e.target === this) {
        closePatientModal();
    }
});
</script>

<?php include '../pages/footer.php'; ?>
                  </div>
</div>


<script src="../assets/js/main.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>
