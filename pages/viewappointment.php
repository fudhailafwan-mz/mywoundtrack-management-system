<?php
// Start the session to access the logged-in patient's data
session_start();

// Check if the patient is logged in, assuming the patient's ID is stored in session
if (!isset($_SESSION['patient_id'])) {
    echo "Please log in to view your appointments.";
    exit;
}

// Retrieve the patient's ID from the session
$patient_id = $_SESSION['patient_id'];

// Include the correct database connection (ensure the path is correct)
include('../connect.php');  // Adjust the path if necessary

// Query to fetch the patient's name and their appointments using a JOIN with the 'patient' table
$sql = "SELECT p.patient_name, a.appointment_id, a.appointment_date, a.appointment_time, a.status 
        FROM appointment a 
        JOIN patient p ON a.patient_id = p.patient_id 
        WHERE a.patient_id = ?";

$stmt = $conn->prepare($sql);

// Check if the statement preparation was successful
if ($stmt === false) {
    die('Error preparing the statement: ' . $conn->error);
}

$stmt->bind_param("i", $patient_id);  // Assuming patient_id is an integer
$stmt->execute();
$result = $stmt->get_result();  // Get the result of the query

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>View Appointments</title>
    <link rel="stylesheet" href="style.css"> <!-- Optional: Add your CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Anton+SC&family=Bebas+Neue&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Patua+One&family=Permanent+Marker&family=Spicy+Rice&family=Ubuntu:ital,wght@0,300;0,400;0,500;0,700;1,300;1,400;1,500;1,700&display=swap" rel="stylesheet">

</head>
<body>

    <?php include './header.php'; ?>

    <div class="container mt-5">
    <?php if ($result->num_rows > 0): ?>
        <?php $row = $result->fetch_assoc(); ?>
        <h3 class="text-center">Welcome, <?php echo $row['patient_name']; ?>!</h3>
        <div class="text-center mb-4">
                <h3>Your Appointments</h3>
            <?php endif; ?>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead class="table-dark">
                    <tr>
                        <th>Date</th>
                        <th>Time</th>
                        <th>Patient</th> <!-- Changed header to show Patient instead of Doctor -->
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    // Reset result pointer to fetch all rows
                    $result->data_seek(0);
                    
                    if ($result->num_rows > 0): 
                        while ($row = $result->fetch_assoc()):
                    ?>
                            <tr>
                                <td><?php echo $row['appointment_date']; ?></td>
                                <td><?php echo $row['appointment_time']; ?></td>
                                <td><?php echo $row['patient_name']; ?></td> <!-- Show the patient's name instead of doctor -->
                                <td><?php echo $row['status']; ?></td>
                            </tr>
                    <?php 
                        endwhile; 
                    else: 
                    ?>
                        <tr>
                            <td colspan="5" class="text-center">No appointments found</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
        <div class="text-center">
            <a href="../pages/home.php" class="btn btn-primary">Back to Home</a>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>


    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Ubuntu';
        }

        .table {
            margin: 10px;
        }

        .text-center {
            margin-top: 60px;
        }
    </style>


</body>

<footer>
        <p>&copy; 2025 Informasi Kesihatan. Semua hak cipta dilindungi.</p>

        <style>
            footer {
            text-align: center;
            padding: 20px;
            background-color: rgb(56, 82, 187);
            color: white;
            margin-top: 403px;
        }
        </style>
    </footer>
</html>

<?php
// Close the connection
$conn->close();
?>