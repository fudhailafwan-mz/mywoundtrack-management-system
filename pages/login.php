<?php
session_start();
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
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign-In Page</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton+SC&family=Bebas+Neue&family=Patua+One&family=Permanent+Marker&family=Spicy+Rice&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/toastify-js/src/toastify.min.css">
  <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/toastify-js"></script>
</head>
<body class="flex items-center justify-center min-h-screen px-4 bg-white [background:radial-gradient(125%_125%_at_50%_10%,#fff_40%,#63e_100%)]">

  <div class="w-full max-w-md bg-white border border-black rounded-3xl p-6 sm:p-8 flex flex-col items-center justify-between shadow-[14px_14px_1px_1px_rgb(0,0,0)]">

    <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6">Sign In</h2>

    <form action="../signInAction.php" method="POST" class="w-full space-y-4">
      <!-- Phone Number -->
      <div>
        <label for="phone" class="block text-sm font-medium text-gray-700">Phone Number</label>
        <input
          type="tel"
          id="phone"
          name="phone_number"
          placeholder="Enter your phone number"
          required
          class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        />
      </div>

      <!-- Password -->
      <div>
        <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          placeholder="••••••••"
          required
          class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        />
      </div>

      <!-- Submit Button -->
      <div>
        <button
          type="submit"
          name="signIn"
          class="w-full py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
          Log In
        </button>
      </div>
    </form>

    <div class="w-full flex flex-col gap-y-4">
  <!-- Link aligned to the left -->
  <div class="flex justify-start">
  <button id="forgotPasswordBtn" class="text-indigo-600 hover:text-indigo-700">
    Forgot your password?
  </button>
</div>

<script>
  document.getElementById("forgotPasswordBtn").addEventListener("click", function () {
    window.location.href = "forgot_password.php";
  });
</script>


  <!-- Button centered -->
  <div class="flex justify-center">
    <button
      id="homeBtn"
      name="signIn"
      class="w-full py-2 bg-gray-600 text-white font-semibold rounded-md hover:bg-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
    >
      Back to Home
    </button>
    <script>
      document.getElementById("homeBtn").addEventListener("click", function () {
        window.location.href = "home.php";
      });
    </script>
  </div>
  <div class="flex justify-center">
    <!-- Sign up link -->
    <p class="text-center text-gray-600">
      Don't have an account? 
      <a href="sign_up.php" class="text-indigo-600 hover:text-indigo-700">Sign up</a>
    </p>
  </div>
</div>

  </div>
</body>
</html>
