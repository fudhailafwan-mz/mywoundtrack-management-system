<?php
// Import sambungan pangkalan data
include 'connect.php';  // Gantikan dengan laluan sebenar jika perlu

// Ambil data daripada borang
$first_name = $_POST['firstName'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$message = $_POST['message'];

// Persediaan untuk masukkan data ke dalam pangkalan data
$sql = "INSERT INTO contact_messages (first_name, email, phone, message) VALUES (?, ?, ?, ?)";

// Sediakan persediaan pernyataan
$stmt = $conn->prepare($sql);

// Ikat parameter untuk pernyataan
$stmt->bind_param("ssss", $first_name, $email, $phone, $message);

// Jalankan pernyataan
if ($stmt->execute()) {
    echo "Mesej anda telah dihantar!";
} else {
    echo "Ralat: " . $stmt->error;
}

// Tutup sambungan
$stmt->close();
$conn->close();
?>
