<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Sign-Up Page</title>
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <link href="https://fonts.googleapis.com/css2?family=Anton+SC&family=Bebas+Neue&family=Patua+One&family=Permanent+Marker&family=Spicy+Rice&display=swap" rel="stylesheet"/>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex items-center justify-center min-h-screen px-4 bg-white [background:radial-gradient(125%_125%_at_50%_10%,#fff_40%,#63e_100%)]">
  <div class="w-full max-w-md bg-white border border-black rounded-3xl p-6 sm:p-8 flex flex-col items-center justify-between shadow-[14px_14px_1px_1px_rgb(0,0,0)]">
    
    <h2 class="text-2xl sm:text-3xl font-bold text-center mb-6">Sign Up</h2>

    <form action="../signUpAction.php" method="POST" class="w-full space-y-4">
      <!-- Name -->
      <div>
        <label for="name" class="block text-sm font-medium text-gray-700">Full Name</label>
        <input
          type="text"
          id="name"
          name="patient_name"
          placeholder="Enter your full name"
          required
          class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500"
        />
      </div>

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

      <!-- Identification Card Number -->
      <div>
        <label for="ic" class="block text-sm font-medium text-gray-700">Identification Card</label>
        <input
          type="text"
          id="ic"
          name="ic"
          placeholder="Your IC number"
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
          name="signUp"
          class="w-full py-2 bg-indigo-600 text-white font-semibold rounded-md hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500"
        >
          Sign Up
        </button>
      </div>
    </form>

    <a href="home.php" class="w-full text-center mt-4 text-indigo-600 hover:text-indigo-700 flex items-center justify-center">
      Back to Home
    </a>

    <p class="mt-4 text-center text-sm text-gray-600">
      Already have an account?
      <a href="login.php" class="text-indigo-600 hover:text-indigo-700">Sign in</a>
    </p>
    
  </div>
</body>
</html>

