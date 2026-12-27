<?php
session_start();

// Redirect if not logged in
if (!isset($_SESSION['patient_id'])) {
    header("Location: login.php");
    exit();
}

$patientId = $_SESSION['patient_id'];
include '../connect.php';

// Initialize messages
$message = '';
$messageType = ''; 

// Fetch patient details
$sql = "SELECT patient_name, username, email, address, phone_number, date_of_birth, image FROM patient WHERE patient_id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $patientId);
$stmt->execute();
$result = $stmt->get_result();
$stmt->close();

if ($result->num_rows === 0) {
    die("No data found for this patient ID.");
}

$row = $result->fetch_assoc();
$profileImage = (!empty($row['image']) && file_exists('../uploads/' . $row['image'])) 
    ? '../uploads/' . $row['image'] 
    : '../file-images/profile2.png';

// Sanitize patient details
$patientName = htmlspecialchars($row['patient_name']);
$username = htmlspecialchars($row['username']);
$email = htmlspecialchars($row['email']);
$address = htmlspecialchars($row['address']);
$phoneNumber = htmlspecialchars($row['phone_number']);
$dateOfBirth = htmlspecialchars($row['date_of_birth']);

// Handle profile update
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['update_profile'])) {
        $name = htmlspecialchars($_POST['name']);
        $email = htmlspecialchars($_POST['email']);
        $address = htmlspecialchars($_POST['address']);
        $phone = htmlspecialchars($_POST['phone']);
        $dob = htmlspecialchars($_POST['dob']);
        
        if ($name !== $patientName || $email !== $email || $address !== $address || $phone !== $phoneNumber || $dob !== $dateOfBirth) {
            $sql = "UPDATE patient SET patient_name = ?, email = ?, address = ?, phone_number = ?, date_of_birth = ? WHERE patient_id = ?";
            $stmt = $conn->prepare($sql);
            $stmt->bind_param("sssssi", $name, $email, $address, $phone, $dob, $patientId);
            
            if ($stmt->execute()) {
                $message = "Profil berjaya dikemaskini!";
                $messageType = 'success';
            } else {
                $message = "Error updating profile: " . $stmt->error;
                $messageType = 'error';
            }
            $stmt->close();
        } else {
            $message = "Tiada sebarang perubahan dilakukan.";
            $messageType = 'info';
        }
    }
    
    // Handle profile image upload
    if (isset($_POST['upload_image']) && isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../uploads/';
        $imageFileType = strtolower(pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($imageFileType, $allowedTypes)) {
            $newFileName = "profile_" . $patientId . "_" . time() . "." . $imageFileType;
            $targetFilePath = $uploadDir . $newFileName;

            if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFilePath)) {
                $sql = "UPDATE patient SET image = ? WHERE patient_id = ?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("si", $newFileName, $patientId);
                
                if ($stmt->execute()) {
                    // Redirect to refresh the page and show the new image
                    header("Location: ".$_SERVER['PHP_SELF']);
                    exit();
                } else {
                    $message = "Error updating profile image.";
                    $messageType = 'error';
                }
                $stmt->close();
            } else {
                $message = "Error uploading file.";
                $messageType = 'error';
            }
        } else {
            $message = "Invalid file type! Only JPG, JPEG, PNG, and GIF are allowed.";
            $messageType = 'error';
        }
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Profile</title>
    <link rel="stylesheet" href="../file-css/profile.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
<style>
/* Profile Container */
.profile-container {
    max-width: 900px;
    margin: 50px auto;
    background: #ffffff;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
}

/* Header */


.profile-header h2 {
    font-size: 24px;
    color: #333;
    margin-bottom: 5px;
}

.profile-header p {
    font-size: 14px;
    color: #777;
}

/* Profile Content */
.profile-content {
    display: grid;
    grid-template-columns: 1fr 2fr;
    gap: 20px;
    align-items: center;
}

/* Profile Image Section */
.profile-image-section {
    text-align: center;
}

.profile-image-section img {
    width: 220px;
    height: 220px;
    border-radius: 50%;
    object-fit: cover;
    border: 3px solid #007bff;
}

/* File Upload */
.file-upload {
    display: inline-block;
    background: #007bff;
    color: white;
    padding: 8px 15px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 14px;
    margin-top: 10px;
}

.file-upload input {
    display: none;
}

.upload-btn {
    display: block;
    background: #28a745;
    color: white;
    border: none;
    padding: 8px;
    margin-top: 10px;
    border-radius: 5px;
    cursor: pointer;
    transition: 0.3s;
}

.upload-btn:hover {
    background: #218838;
}

/* Profile Form */
.profile-form {
    display: grid;
    gap: 15px;
}

.form-group {
    display: flex;
    flex-direction: column;
}

.form-group label {
    font-weight: 500;
    color: #555;
    margin-bottom: 5px;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 5px;
    font-size: 14px;
    background: #f8f9fa;
    transition: 0.3s;
}

.form-group input:focus {
    border-color: #007bff;
    background: #fff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
}

/* Save Button */
.save-btn {
    padding: 10px;
    background-color: #007bff;
    color: white;
    font-size: 16px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.save-btn:hover {
    background-color: #0056b3;
}

/* Responsive Design */
@media (max-width: 768px) {
    .profile-content {
        grid-template-columns: 1fr;
    }

    .profile-image-section {
        margin-bottom: 20px;
    }
}


</style>
</head>
<body>
    <?php include './header.php'; ?>

    <div class="profile-container">

    <div class="profile-content">
        <!-- Profile Image Section -->
        <div class="profile-image-section">
            <img src="<?= $profileImage; ?>" alt="Profile Image">
            <form method="post" enctype="multipart/form-data">
                <label class="file-upload">
                    <input type="file" name="profile_image">
                    Upload New Image
                </label>
                <button type="submit" name="upload_image" class="upload-btn">Update Image</button>
            </form>
        </div>

        <!-- Profile Details Form -->
        <form method="post" class="profile-form">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" value="<?= $patientName; ?>">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" value="<?= $email; ?>">
            </div>
            <div class="form-group">
                <label>Address</label>
                <input type="text" name="address" value="<?= $address; ?>">
            </div>
            <div class="form-group">
                <label>Phone Number</label>
                <input type="tel" name="phone" value="<?= $phoneNumber; ?>">
            </div>
            <div class="form-group">
                <label>Date of Birth</label>
                <input type="date" name="dob" value="<?= $dateOfBirth; ?>">
            </div>
            <button type="submit" name="update_profile" class="save-btn">Save Changes</button>
        </form>
    </div>
</div>


    <div class="popup" id="popup"></div>

    <script>
        // Function to show a popup message
        const showMessage = (message, type) => {
            const popup = document.getElementById('popup');
            popup.textContent = message;
            popup.className = `popup ${type}`;
            popup.style.display = 'block';
            setTimeout(() => {
                popup.style.display = 'none';
            }, 3000);
        };

        // File input change handler
        document.querySelector('.file-input').addEventListener('change', function() {
            const fileNameDisplay = document.getElementById('file-name');
            if (this.files.length > 0) {
                fileNameDisplay.textContent = this.files[0].name;
            } else {
                fileNameDisplay.textContent = '';
            }
        });

        <?php if (!empty($message)): ?>
        showMessage("<?php echo $message; ?>", "<?php echo $messageType; ?>");
        <?php endif; ?>
    </script>
</body>
<footer>
    <p>&copy; 2025 Informasi Kesihatan</p>
</footer>
<style>
    footer {
        text-align: center;
        padding: 20px;
        background-color: rgb(56, 82, 187);
        color: white;
        margin-top: 80px;
    }
