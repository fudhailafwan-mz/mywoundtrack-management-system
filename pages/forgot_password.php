<?php
session_start();
include '../connect.php'; // Make sure this sets up $conn

$success = '';
$error = '';
$redirect = false;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $fullname = $_POST["name"];
    $phone = $_POST["phone"];
    $ic = $_POST["ic"];

    // First: Check in the patient table
    $stmt = $conn->prepare("SELECT * FROM patient WHERE patient_name = ? AND phone_number = ? AND ic = ?");
    $stmt->bind_param("sss", $fullname, $phone, $ic);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $_SESSION['reset_user'] = ['ic' => $ic, 'role' => 'patient'];
        $success = "✅ Identity verified! Redirecting to reset page...";
        $redirect = true;
    } else {
        // Second: Check in the doctor table
        $stmt = $conn->prepare("SELECT * FROM doctor WHERE doctor_name = ? AND phone_number = ? AND ic = ?");
        $stmt->bind_param("sss", $fullname, $phone, $ic);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $_SESSION['reset_user'] = ['ic' => $ic, 'role' => 'doctor'];
            $success = "✅ Identity verified! Redirecting to reset page...";
            $redirect = true;
        } else {
            $error = "❌ Details do not match any user in our system.";
        }
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center relative">

  <!-- Toast Alert -->
  <?php if (!empty($success)): ?>
    <div id="toast-success" class="fixed top-5 right-5 z-50 bg-green-500 text-white px-6 py-4 rounded shadow-lg animate-slide-in">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php elseif (!empty($error)): ?>
    <div class="fixed top-5 right-5 z-50 bg-red-500 text-white px-6 py-4 rounded shadow-lg animate-slide-in">
      <?= htmlspecialchars($error) ?>
    </div>
  <?php endif; ?>

  <!-- Main Form -->
  <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 w-full max-w-md">
    <h2 class="text-xl font-bold mb-6 text-center text-gray-700">Forgot Password</h2>

    <form action="forgot_password.php" method="POST" class="space-y-4">
      <div>
        <label class="block text-gray-700">Full Name</label>
        <input type="text" name="name" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" />
      </div>
      <div>
        <label class="block text-gray-700">Phone Number</label>
        <input type="text" name="phone" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" />
      </div>
      <div>
        <label class="block text-gray-700">Identification Card (IC)</label>
        <input type="text" name="ic" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" />
      </div>
      <div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Verify</button>
      </div>
    </form>
  </div>

  <?php if ($redirect): ?>
    <script>
      // Fade out toast and redirect
      setTimeout(() => {
        document.getElementById('toast-success').classList.add('opacity-0');
      }, 3000);

      setTimeout(() => {
        window.location.href = "reset_password.php";
      }, 4000);
    </script>
  <?php endif; ?>

  <style>
    .animate-slide-in {
      animation: slide-in 0.5s ease-out;
    }

    @keyframes slide-in {
      from {
        transform: translateX(100%);
        opacity: 0;
      }
      to {
        transform: translateX(0);
        opacity: 1;
      }
    }
  </style>
</body>
</html>
