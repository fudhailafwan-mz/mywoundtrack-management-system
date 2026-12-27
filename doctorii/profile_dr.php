<?php
session_start();  // Start the session

// Check if the user is a doctor
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'doctor') {
    // If not a doctor, redirect to the login page
    $_SESSION['error_message'] = "You must be logged in as a doctor to access this page.";
    header("Location: ../pages/login.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Doctor Profile</title>
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined" rel="stylesheet" />
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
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

        // Get the doctor's data
        try {
            $stmt = $conn->prepare("SELECT * FROM doctor WHERE doctor_id = ?");
            $stmt->bind_param("i", $_SESSION['user_id']);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($doctor = $result->fetch_assoc()) {
                $doctorName = $doctor['doctor_name'];
            } else {
                throw new Exception("Doctor profile not found");
            }
        } catch (Exception $e) {
            $_SESSION['error_message'] = "Error loading profile: " . $e->getMessage();
            header("Location: ../pages/login.php");
            exit();
        }

        // Set the page details
        $title = "Doctor Profile";
        $navigator = "Doctor";
        $userDetails = [
            'name' => $doctorName,
            'description' => 'Doctor'
        ];

        include '../header.php';
        ?>

        <!-- Doctor Details Section -->
        <form method="POST" action="update_doctor_profile.php" enctype="multipart/form-data" class="w-full bg-white rounded-lg shadow-md overflow-hidden">

            <!-- Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-4">
                    <div class="relative">
                        <?php
                        if (!empty($doctor['profile_image'])) {
                            // Get the image data
                            $imageData = $doctor['profile_image'];

                            // Convert binary data to base64
                            $base64 = base64_encode($imageData);
                            $imageSrc = 'data:image/jpeg;base64,' . $base64;
                        ?>
                            <img id="profile-img" src="<?php echo $imageSrc; ?>"
                                alt="Doctor Profile" class="w-20 h-20 rounded-full object-cover shadow-md">
                        <?php } else { ?>
                            <img id="profile-img" src="./person.png"
                                alt="Doctor Profile" class="w-20 h-20 rounded-full object-cover shadow-md">
                        <?php } ?>
                        <div class="absolute bottom-0 right-0 bg-white rounded-full p-1 shadow border cursor-pointer"
                            onclick="document.getElementById('file-input').click();">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536M9 13l6.364-6.364a1.5 1.5 0 012.121 0l.879.879a1.5 1.5 0 010 2.121L12 16H9v-3z" />
                            </svg>
                        </div>
                        <input type="file" name="image" id="file-input" class="hidden" accept="image/jpeg,image/png,image/gif" onchange="previewImage(event)">
                    </div>

                    <!-- Doctor Info -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($doctor['doctor_name']); ?></h2>
                        <p class="text-gray-600"><?php echo htmlspecialchars($doctor['specialization']); ?></p>
                    </div>
                </div>
            </div>

            <!-- Form Fields Section -->
            <div class="p-6 space-y-6">
                <input type="hidden" name="doctor_id" value="<?php echo $doctor['doctor_id']; ?>">

                <!-- Personal Information -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div>
                        <label for="full-name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="full-name" name="full-name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($doctor['doctor_name']); ?>" required>
                    </div>

                    <!-- Doctor ID -->
                    <div>
                        <label for="doctor-id" class="block text-sm font-medium text-gray-700 mb-1">Doctor ID</label>
                        <input type="text" id="doctor-id" name="doctor-id" readonly
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                            value="<?php echo htmlspecialchars($doctor['doctor_id']); ?>">
                    </div>

                    <!-- NRIC -->
                    <div>
                        <label for="nric" class="block text-sm font-medium text-gray-700 mb-1">NRIC Number</label>
                        <input type="text" id="nric" name="nric"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($doctor['ic']); ?>" required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="account-password" class="block text-sm font-medium text-gray-700 mb-1">Account Password</label>
                        <div class="relative">
                            <input type="password" id="account-password" name="account-password"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 pr-10"
                                placeholder="Enter new password (leave blank to keep current)">
                            <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 px-3 flex items-center hover:bg-gray-100 rounded-r-md transition-colors duration-200 focus:outline-none">
                                <!-- Eye Show Icon (visible by default) -->
                                <svg id="eye-show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 hover:text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <!-- Eye Hide Icon (hidden by default) -->
                                <svg id="eye-hide" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 hover:text-gray-700 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.963 9.963 0 013.378-4.568M6.707 6.707A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.963 9.963 0 01-1.263 2.592M15 12a3 3 0 11-6 0 3 3 0 016 0zM3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div>
                        <label for="phone-number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" id="phone-number" name="phone-number"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($doctor['phone_number']); ?>" required>
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="home-address" class="block text-sm font-medium text-gray-700 mb-1">Home Address</label>
                        <input type="text" id="home-address" name="home-address"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($doctor['address']); ?>" required>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-4">
                    <button type="submit" class="px-6 py-2 bg-blue-600 text-white font-medium rounded-md shadow-sm hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-colors">
                        Save Changes
                    </button>
                </div>
            </div>
        </form>

        <?php include '../pages/footer.php'; ?>

    </div>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        // Toggle password visibility
        function togglePassword() {
            const passwordInput = document.getElementById("account-password");
            const eyeShow = document.getElementById("eye-show");
            const eyeHide = document.getElementById("eye-hide");

            if (passwordInput.type === "password") {
                passwordInput.type = "text";
                eyeShow.classList.add("hidden");
                eyeHide.classList.remove("hidden");
            } else {
                passwordInput.type = "password";
                eyeShow.classList.remove("hidden");
                eyeHide.classList.add("hidden");
            }
        }

        // Preview selected image
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('profile-img');

            if (input.files && input.files[0]) {
                const file = input.files[0];
                const maxSize = 5 * 1024 * 1024; // 5MB
                const allowedTypes = ['image/jpeg', 'image/png', 'image/gif'];

                // Validate file type
                if (!allowedTypes.includes(file.type)) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Invalid File Type',
                        text: 'Only JPG, PNG, and GIF images are allowed.'
                    });
                    input.value = '';
                    return;
                }

                // Validate file size
                if (file.size > maxSize) {
                    Swal.fire({
                        icon: 'error',
                        title: 'File Too Large',
                        text: 'Maximum file size is 5MB.'
                    });
                    input.value = '';
                    return;
                }

                // Preview the image
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(file);
            }
        }
    </script>
</body>

</html>