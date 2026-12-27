<?php
// Connect to the database
include('../connect.php');

// Start session
session_start();
if (!isset($_SESSION['patient_id'])) {
    header('Location: login.php');
    exit();
}

$patient_id = $_SESSION['patient_id'];

// Fetch patient's name securely
$sql_patient = "SELECT patient_name FROM patient WHERE patient_id = ?";
$stmt_patient = $conn->prepare($sql_patient);
$stmt_patient->bind_param('i', $patient_id);
$stmt_patient->execute();
$result_patient = $stmt_patient->get_result();

$patient_name = '';
if ($result_patient->num_rows > 0) {
    $patient_data = $result_patient->fetch_assoc();
    $patient_name = htmlspecialchars($patient_data['patient_name']);
}
$stmt_patient->close();

// Function to get the day of the week from a given date
function getDayOfWeek($date) {
    return date('l', strtotime($date)); // 'l' gives the full name of the day
}

// Handle date selection
$selected_date = isset($_GET['record_date']) ? $_GET['record_date'] : '';
if ($selected_date) {
    $selected_date = htmlspecialchars($selected_date);
}

// Fetch dates securely
$dates_query = "SELECT DISTINCT date FROM medical_record WHERE patient_id = ? ORDER BY date DESC";
$stmt_dates = $conn->prepare($dates_query);
$stmt_dates->bind_param('i', $patient_id);
$stmt_dates->execute();
$dates_result = $stmt_dates->get_result();
$stmt_dates->close();

// Fetch records securely based on selected date
$records_query = "SELECT * FROM medical_record WHERE patient_id = ? AND date = ? ORDER BY date DESC";
$stmt_records = $conn->prepare($records_query);
$stmt_records->bind_param('is', $patient_id, $selected_date);
$records = [];
if ($selected_date) {
    $stmt_records->execute();
    $result_records = $stmt_records->get_result();
    while ($row = $result_records->fetch_assoc()) {
        $records[] = $row;
    }
}
$stmt_records->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Medical Records</title>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.3/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Ubuntu:wght@300;400;500;700&display=swap" rel="stylesheet">
  <style>
    * {
      font-family: 'Ubuntu';
    }

    body {
      background-color: rgb(209, 171, 76);
      margin: 0;
      padding: 0;
      display: flex;
      flex-direction: column;
      min-height: 100vh;
    }

    .container {
      flex: 1;
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      background-color: #fff;
      border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    }

    h3.medical-record-heading {
      font-size: 24px;
      color: #333;
      margin-bottom: 20px;
    }

    .date-selector {
      margin-bottom: 20px;
    }

    .date-selector select {
      padding: 8px;
      font-size: 16px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }

    .record-card {
      background-color: #f9f9f9;
      border-radius: 8px;
      box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
      margin-bottom: 20px;
      padding: 15px;
    }

    .record-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 15px;
    }

    .record-header-info {
      font-weight: bold;
      color: #333;
    }

    .field-group {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 15px;
      margin-bottom: 15px;
    }

    .field {
      background-color: #fff;
      padding: 10px;
      border: 1px solid #ddd;
      border-radius: 4px;
    }

    .field label {
      font-weight: bold;
      color: #555;
    }

    .field span {
      color: #333;
    }

    .message {
      color: #777;
      font-size: 16px;
    }

    .back-btn {
      display: inline-block;
      padding: 10px 20px;
      background-color: #007bff;
      color: #fff;
      border-radius: 4px;
      text-decoration: none;
      font-size: 16px;
      margin-top: 20px;
    }

    .back-btn:hover {
      background-color: #0056b3;
    }

    .field img {
      width: 100%;
      max-width: 300px;
      height: auto;
      border-radius: 4px;
      margin-top: 10px;
    }

    @media (max-width: 768px) {
      .field-group {
        grid-template-columns: 1fr;
      }

      .record-header {
        flex-direction: column;
        align-items: flex-start;
      }

      .record-header-info {
        margin-bottom: 10px;
      }

      .back-btn {
        width: 100%;
      }
    }

    footer {
      text-align: center;
      padding: 20px;
      background-color: rgb(56, 82, 187);
      color: white;
      margin-top: auto;
    }
  </style>
</head>
<body>
  <?php include './header.php'; ?>

  <div class="container">
    <h3 class="medical-record-heading">Rekod Rawatan</h3>
    <div class="date-selector">
      <form method="get">
        <label for="record_date">Pilih Tarikh:</label>
        <select name="record_date" id="record_date" onchange="this.form.submit()">
          <option value="">--Pilih--</option>
          <?php while ($date_row = $dates_result->fetch_assoc()): ?>
            <option value="<?= htmlspecialchars($date_row['date']) ?>" <?= $selected_date == $date_row['date'] ? 'selected' : '' ?>>
              <?= htmlspecialchars($date_row['date']) ?>
            </option>
          <?php endwhile; ?>
        </select>
      </form>
    </div>

    <?php if ($selected_date && !empty($records)): ?>
      <?php foreach ($records as $row): ?>
  <div class="diary-entry">
    <div class="field-group">
      <div class="field"><label>Wound Type:</label><span> <?= htmlspecialchars($row['wound_type']) ?></span></div>
      <div class="field"><label>Length (cm):</label><span> <?= htmlspecialchars($row['length']) ?></span></div>
      <div class="field"><label>Width (cm):</label><span> <?= htmlspecialchars($row['width']) ?></span></div>
      <div class="field"><label>Depth (cm):</label><span> <?= htmlspecialchars($row['depth']) ?></span></div>
      <div class="field"><label>Necrotic Tissue (%):</label><span> <?= htmlspecialchars($row['necrotic']) ?></span></div>
      <div class="field"><label>Slough Tissue (%):</label><span> <?= htmlspecialchars($row['slough']) ?></span></div>
      <div class="field"><label>Granulation Tissue (%):</label><span> <?= htmlspecialchars($row['granulation']) ?></span></div>
      <div class="field"><label>Epithelial Tissue (%):</label><span> <?= htmlspecialchars($row['epithelial']) ?></span></div>
      <div class="field"><label>Exudate Level:</label><span> <?= isset($row['exudate_level']) ? htmlspecialchars($row['exudate_level']) : 'N/A' ?></span></div>
      <div class="field"><label>Exudate Type:</label><span> <?= isset($row['exudate_type']) ? htmlspecialchars($row['exudate_type']) : 'N/A' ?></span></div>
      <div class="field"><label>Odor:</label><span> <?= isset($row['odor']) ? htmlspecialchars($row['odor']) : 'N/A' ?></span></div>
    </div>

    <?php if (!empty($row['wound_image'])): ?>
      <div class="field">
        <p><strong>Gambar Luka:</strong></p>
<div class="image-container">
    <?php
    $image_data = $row['wound_image'];
    
    // Check if the image data is a file path or BLOB data
    if (!empty($image_data)) {
        if (strpos($image_data, 'uploads/') === 0 || strpos($image_data, '../uploads/') === 0) {
            // If it's a file path
            $image_path = '../uploads/' . basename($image_data);
            echo '<img src="' . htmlspecialchars($image_path) . '" alt="Gambar Luka" />';
        } else {
            // If it's BLOB data (base64 encoded)
            echo '<img src="data:image/jpeg;base64,' . base64_encode($image_data) . '" alt="Gambar Luka" />';
        }
    } else {
        echo "<p>No image available for this record.</p>";
    }
    ?>
</div>

      </div>
    <?php endif; ?>

    <div class="message"><?= isset($row['message']) ? htmlspecialchars($row['message']) : 'No additional notes.' ?></div>
    <a href="medical-records.php" class="back-btn">Kembali</a>
  </div>
      <?php endforeach; ?>
    <?php elseif ($selected_date): ?>
      <p>No records available for this date.</p>
    <?php endif; ?>

  </div>

  <footer>
    <p>Medical Records System</p>
  </footer>
</body>
</html>
