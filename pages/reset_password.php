<?php
session_start();
include '../connect.php';

$success = '';
$error = '';
$redirect = false;

// Check that the user has gone through forgot_password.php
if (!isset($_SESSION['reset_user'])) {
    header("Location: forgot_password.php");
    exit;
}

$ic = $_SESSION['reset_user']['ic'];
$role = $_SESSION['reset_user']['role'];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $newPassword = $_POST["new_password"];
    $confirmPassword = $_POST["confirm_password"];

    if ($newPassword !== $confirmPassword) {
        $error = "❌ Passwords do not match.";
    } else {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        if ($role === 'patient') {
            $stmt = $conn->prepare("UPDATE patient SET password_hash = ? WHERE ic = ?");
        } else {
            $stmt = $conn->prepare("UPDATE doctor SET password_hash = ? WHERE ic = ?");
        }

        $stmt->bind_param("ss", $hashedPassword, $ic);
        if ($stmt->execute()) {
            $success = "✅ Password successfully updated. Redirecting to login...";
            $redirect = true;
            unset($_SESSION['reset_user']); // Remove session for security
        } else {
            $error = "❌ Failed to update password. Try again.";
        }
        $stmt->close();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center relative">
  <!-- Toast -->
  <?php if (!empty($success)): ?>
    <div id="toast-success" class="fixed top-5 right-5 z-50 bg-green-500 text-white px-6 py-4 rounded shadow-lg animate-slide-in">
      <?= htmlspecialchars($success) ?>
    </div>
  <?php endif; ?>

  <div class="bg-white shadow-md rounded px-8 pt-6 pb-8 mb-4 w-full max-w-md">
    <h2 class="text-xl font-bold mb-6 text-center text-gray-700">Reset Your Password</h2>

    <?php if (!empty($error)): ?>
      <p class="text-red-500 text-center mb-4"><?= htmlspecialchars($error) ?></p>
    <?php endif; ?>

    <form method="POST" action="reset_password.php" class="space-y-4">
      <div>
        <label class="block text-gray-700">New Password</label>
        <input type="password" name="new_password" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" />
      </div>
      <div>
        <label class="block text-gray-700">Confirm Password</label>
        <input type="password" name="confirm_password" required class="w-full px-4 py-2 border rounded-md focus:outline-none focus:ring focus:border-blue-300" />
      </div>
      <div>
        <button type="submit" class="w-full bg-indigo-600 text-white py-2 rounded hover:bg-indigo-700">Reset Password</button>
      </div>
    </form>
  </div>

  <?php if ($redirect): ?>
    <script>
      // Fade out toast after 3 seconds and redirect after 4
      setTimeout(() => {
        document.getElementById('toast-success').classList.add('opacity-0');
      }, 3000);

      setTimeout(() => {
        window.location.href = "login.php";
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
