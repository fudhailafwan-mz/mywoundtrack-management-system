<?php
session_start();

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    $_SESSION['error_message'] = "You must be logged in as an doctor to access this page.";
    header("Location: ../pages/login.php");
    exit();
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

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Patient Management</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet" />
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
    include '../connect.php'; 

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
      $title = "Dashboard Overview";
      $navigator = "Doctor";
      $userDetails = [
        'name' => $doctorName,
        'description' => 'Doctor'
      ];
      include '../header.php';
    
    $patient_query = mysqli_query($conn, "SELECT COUNT(*) AS total_patients FROM patient");
    $patient_row = mysqli_fetch_assoc($patient_query);
    $total_patients = $patient_row['total_patients'];

    $doctor_query = mysqli_query($conn, "SELECT COUNT(*) AS total_doctors FROM doctor");
    $doctor_row = mysqli_fetch_assoc($doctor_query);
    $total_doctors = $doctor_row['total_doctors'];

    $appointment_query = mysqli_query($conn, "SELECT COUNT(*) AS total_appointments FROM appointment");
    $appointment_row = mysqli_fetch_assoc($appointment_query);
    $total_appointments = $appointment_row['total_appointments'];

    $wound_treatment_query = mysqli_query($conn, "SELECT COUNT(*) AS total_wound_treatments FROM wound_care_plan");
    $wound_treatment_row = mysqli_fetch_assoc($wound_treatment_query);
    $total_wound_treatments = $wound_treatment_row['total_wound_treatments'];

    $wound_assessment_query = mysqli_query($conn, "SELECT COUNT(*) AS total_wound_assessments FROM wound_assessment");
    $wound_assessment_row = mysqli_fetch_assoc($wound_assessment_query);
    $total_wound_assessments = $wound_assessment_row['total_wound_assessments'];
    ?>

<!-- Dashboard Cards -->
<section id="status" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5 gap-4 w-full p-4 bg-neutral-50 rounded shadow-md mb-4">
  <article class="p-4 py-2 rounded bg-sky-400 text-center hover:bg-sky-500 transition-colors duration-200">
    <h1 class="text-sm sm:text-lg font-semibold text-white">PATIENT</h1>
    <p class="text-xl sm:text-2xl font-medium text-white mt-2"><?php echo $total_patients; ?></p>
  </article>
  <article class="p-4 py-2 rounded bg-teal-400 text-center hover:bg-teal-500 transition-colors duration-200">
    <h1 class="text-sm sm:text-lg font-semibold text-white">DOCTOR</h1>
    <p class="text-xl sm:text-2xl font-medium text-white mt-2"><?php echo $total_doctors; ?></p>
  </article>
  <article class="p-4 py-2 rounded bg-purple-400 text-center hover:bg-purple-500 transition-colors duration-200">
    <h1 class="text-sm sm:text-lg font-semibold text-white">APPOINTMENT</h1>
    <p class="text-xl sm:text-2xl font-medium text-white mt-2"><?php echo $total_appointments; ?></p>
  </article>
  <article class="p-4 py-2 rounded bg-pink-400 text-center hover:bg-pink-500 transition-colors duration-200">
    <h1 class="text-sm sm:text-lg font-semibold text-white">WOUND TREATMENTS</h1>
    <p class="text-xl sm:text-2xl font-medium text-white mt-2"><?php echo $total_wound_treatments; ?></p>
  </article>
  <article class="p-4 py-2 rounded bg-amber-400 text-center hover:bg-amber-500 transition-colors duration-200">
    <h1 class="text-sm sm:text-lg font-semibold text-white">WOUND ASSESSMENTS</h1>
    <p class="text-xl sm:text-2xl font-medium text-white mt-2"><?php echo $total_wound_assessments; ?></p>
  </article>
</section>

<!-- Bar Graph -->
<?php
$current_year = date('Y');
$monthly_appointments_query = mysqli_query($conn, "
  SELECT DATE_FORMAT(appointment_date, '%M %Y') AS month, COUNT(*) AS total
  FROM appointment
  GROUP BY MONTH(appointment_date), YEAR(appointment_date)
  ORDER BY YEAR(appointment_date), MONTH(appointment_date)
");      

$months = [];
$totals = [];
$all_months = [];
foreach (range(1, 12) as $month_num) {
  $all_months[] = date('F Y', strtotime("$current_year-$month_num-01"));  
}
foreach ($all_months as $month) {
  $months[] = date('F', strtotime($month));
  $totals[] = 0;
}
while ($row = mysqli_fetch_assoc($monthly_appointments_query)) {
  $month_index = array_search(date('F', strtotime($row['month'])), $months);
  if ($month_index !== false) {
    $totals[$month_index] = $row['total'];
  }
}
?>

<section class="w-full px-4 py-6 bg-slate-50 rounded border shadow shadow-gray-400">
  <h1 class="text-base sm:text-xl mb-4 text-center">Total Appointments by Month <?php echo $current_year; ?></h1>
  <div class="w-full overflow-x-auto">
    <canvas id="barChart" class="w-full max-w-3xl mx-auto" height="300"></canvas>
  </div>
</section>

<script>
  const months = <?php echo json_encode($months); ?>;
  const totals = <?php echo json_encode($totals); ?>;
  const ctx = document.getElementById('barChart').getContext('2d');
  const barChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: months,
      datasets: [{
        label: 'Monthly Appointments',
        data: totals,
        backgroundColor: 'rgba(59, 130, 246, 0.5)',
        borderColor: 'rgba(59, 130, 246, 1)',
        borderWidth: 1
      }]
    },
    options: {
      responsive: true,
      scales: {
        y: {
          beginAtZero: true,
          ticks: {
            stepSize: 1
          }
        }
      },
    }
  });
</script>

<?php include '../pages/footer.php'; ?>
</div>

<script src="../assets/js/main.js"></script>
<script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
<script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>

<script>
  // Check if this is the first visit in this session
  if (!sessionStorage.getItem('welcomeShown')) {
    Toastify({
      text: "Welcome back, Dr. <?php echo $doctorName; ?>!",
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
</body>
</html>
