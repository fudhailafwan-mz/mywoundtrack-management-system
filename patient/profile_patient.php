<?php
session_start();

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
    $_SESSION['error_message'] = "You must be logged in as a patient to access this page.";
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
    <title>Patient Profile</title>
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

        if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'patient') {
            header("Location: ../pages/login.php");
            exit();
        }

        $stmt = $conn->prepare("SELECT patient_id, patient_name, ic, phone_number, password_hash, gender, occupation, race, profile_image, date_of_birth, address FROM patient WHERE patient_id = ?");
        $stmt->bind_param("i", $_SESSION['user_id']);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($patient = $result->fetch_assoc()) {
            $patientName = $patient['patient_name'];
        } else {
            $patientName = "Unknown Patient";
        }

        $title = "Patient Profile";
        $navigator = "Patient";
        $userDetails = [
            'name' => $patientName,
            'description' => 'Patient'
        ];

        include '../header.php';
        ?>

        <form method="POST" action="update_patient_profile.php" enctype="multipart/form-data" class="w-full bg-white rounded-lg shadow-md overflow-hidden">
            <!-- Profile Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-4">
                    <!-- Profile Picture -->
                    <div class="relative">
                        <?php if (!empty($patient['profile_image'])): ?>
                            <img id="profile-img" src="data:profile_image/jpeg;base64,<?php echo base64_encode($patient['profile_image']); ?>" 
                                 alt="Patient Profile" class="w-20 h-20 rounded-full object-cover shadow-md">
                        <?php else: ?>
                            <img id="profile-img" src="./person.png"
                                 alt="Patient Profile" class="w-20 h-20 rounded-full object-cover shadow-md">
                        <?php endif; ?>
                        <div class="absolute bottom-0 right-0 bg-white rounded-full p-1 shadow border cursor-pointer"
                             onclick="document.getElementById('file-input').click();">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 text-gray-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15.232 5.232l3.536 3.536M9 13l6.364-6.364a1.5 1.5 0 012.121 0l.879.879a1.5 1.5 0 010 2.121L12 16H9v-3z" />
                            </svg>
                        </div>
                        <input type="file" name="profile_image" id="file-input" class="hidden" accept="image/*" onchange="previewImage(event)">
                    </div>

                    <!-- Patient Info -->
                    <div>
                        <h2 class="text-xl font-semibold text-gray-800"><?php echo htmlspecialchars($patient['patient_name']); ?></h2>
                    </div>
                </div>
            </div>

            <!-- Form Fields Section -->
            <div class="p-6 space-y-6">
                <input type="hidden" name="patient_id" value="<?php echo $patient['patient_id']; ?>">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Full Name -->
                    <div>
                        <label for="full-name" class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
                        <input type="text" id="full-name" name="full-name"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($patient['patient_name']); ?>" required>
                    </div>

                    <!-- Patient ID -->
                    <div>
                        <label for="patient-id" class="block text-sm font-medium text-gray-700 mb-1">Patient ID</label>
                        <input type="text" id="patient-id" name="patient-id" readonly
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm bg-gray-100"
                            value="<?php echo htmlspecialchars($patient['patient_id']); ?>">
                    </div>

                    <!-- NRIC -->
                    <div>
                        <label for="nric" class="block text-sm font-medium text-gray-700 mb-1">NRIC Number</label>
                        <input type="text" id="nric" name="nric"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($patient['ic']); ?>" required>
                    </div>

                    <!-- Occupation -->
                    <div>
                        <label for="occupation" class="block text-sm font-medium text-gray-700 mb-1">Occupation</label>
                        <input type="occupation" id="occupation" name="occupation"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($patient['occupation']); ?>" required>
                    </div>

                    <!-- RACE -->
                    <div>
                        <label for="race" class="block text-sm font-medium text-gray-700 mb-1">Race</label>
                        <input type="text" id="race" name="race"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($patient['race']); ?>" required>
                    </div>


                    <!-- Phone -->
                    <div>
                        <label for="phone-number" class="block text-sm font-medium text-gray-700 mb-1">Phone Number</label>
                        <input type="tel" id="phone-number" name="phone-number"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($patient['phone_number']); ?>" required>
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="account-password" class="block text-sm font-medium text-gray-700 mb-1">Account Password</label>
                        <div class="relative">
                            <input type="password" id="account-password" name="account-password"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500 pr-10"
                                placeholder="Enter new password (leave blank to keep current)">
                            <button type="button" onclick="togglePassword()"
                                class="absolute inset-y-0 right-0 px-3 flex items-center hover:bg-gray-100 rounded-r-md transition-colors duration-200">
                                <svg id="eye-show" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 hover:text-gray-700" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg id="eye-hide" xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-gray-500 hover:text-gray-700 hidden" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.477 0-8.268-2.943-9.542-7a9.963 9.963 0 013.378-4.568M6.707 6.707A9.956 9.956 0 0112 5c4.477 0 8.268 2.943 9.542 7a9.963 9.963 0 01-1.263 2.592M15 12a3 3 0 11-6 0 3 3 0 016 0zM3 3l18 18" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Address -->
                    <div class="md:col-span-2">
                        <label for="home-address" class="block text-sm font-medium text-gray-700 mb-1">Home Address</label>
                        <input type="text" id="home-address" name="home-address"
                            class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                            value="<?php echo htmlspecialchars($patient['address']); ?>" required>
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
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('profile-img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function togglePassword() {
            const passwordInput = document.getElementById("account-password");
            const eyeShow = document.getElementById("eye-show");
            const eyeHide = document.getElementById("eye-hide");

            const isShowing = passwordInput.type === "password";
            passwordInput.type = isShowing ? "text" : "password";

            eyeShow.classList.toggle("hidden", !isShowing);
            eyeHide.classList.toggle("hidden", isShowing);
            passwordInput.focus();
        }

        function updateReportLabels() {
            const labels = document.querySelectorAll('.report-label');
            labels.forEach(label => {
                label.textContent = window.innerWidth < 425 ? 'More' : 'View Report';
            });
        }
        window.addEventListener('load', updateReportLabels);
        window.addEventListener('resize', updateReportLabels);
    </script>
    <script src="../assets/js/main.js"></script>
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
</body>
</html>


<?php
include '../connect.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && $_SESSION['role'] === 'patient') {
    $patientId = $_SESSION['user_id'];
    $fullName = $_POST['full-name'];
    $nric = $_POST['nric'];
    $address = $_POST['home-address'];
    $phone = $_POST['phone-number'];
    $newPassword = $_POST['account-password'];

    // Handle password update only if new password provided
    $passwordUpdate = '';
    if (!empty($newPassword) && $newPassword !== "••••••••") {
        $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
        $passwordUpdate = ", password_hash = '$hashedPassword'";
    }

    // Handle image upload
    $imageUpdate = '';
    $imageData = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $imageTmp = $_FILES['profile_image']['tmp_name'];
        $imageData = file_get_contents($imageTmp);
        $imageUpdate = ", profile_image = ?";
    }

    try {
        $sql = "UPDATE patient SET patient_name = ?, ic = ?, address = ?, phone_number = ?";
        $types = "ssss";
        $params = [$fullName, $nric, $address, $phone];
    
        if (!empty($passwordUpdate)) {
            $sql .= ", password_hash = ?";
            $types .= "s";
            $params[] = $hashedPassword;
        }
    
        if (!empty($imageUpdate)) {
            $sql .= ", profile_image = ?";
            $types .= "b";
            $params[] = $imageData;
        }
    
        $sql .= " WHERE patient_id = ?";
        $types .= "i";
        $params[] = $patientId;
    
        $stmt = $conn->prepare($sql);
    
        // Use references for bind_param
        $bind_names[] = $types;
        foreach ($params as $key => $value) {
            $bind_names[] = &$params[$key];
        }
    
        call_user_func_array([$stmt, 'bind_param'], $bind_names);
    
        // Send image data if applicable
        if (!empty($imageUpdate)) {
            $index = strpos($types, 'b');
            if ($index !== false) {
                $stmt->send_long_data($index, $imageData);
            }
        }
    
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Profile updated successfully!";
        } else {
            $_SESSION['error_message'] = "Error updating profile: " . $stmt->error;
        }
    
        $stmt->close();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Database error: " . $e->getMessage();
    }
    

    header("Location: profile_patient.php");
    exit();
}
?>