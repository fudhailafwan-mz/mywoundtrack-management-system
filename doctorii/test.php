<?php
// test.php

$mysqli = new mysqli("localhost", "root", "", "woundscare");
if ($mysqli->connect_error) {
    die("Connection failed: " . $mysqli->connect_error);
}

// Collect basic visit data
$ic = $_POST['ic'] ?? null;
$visit_date = $_POST['visit_date'] ?? null;
$visit_time = $_POST['visit_time'] ?? null;
$chief_complaint = $_POST['chief_complaint'] ?? null;
$history_illness = $_POST['history_illness'] ?? null;
$blood_pressure = $_POST['blood_pressure'] ?? null;
$heart_rate = $_POST['heart_rate'] ?? null;
$temperature = $_POST['temperature'] ?? null;
$spo2 = $_POST['spo2'] ?? null;
$rbs = $_POST['rbs'] ?? null;
$pain_score = $_POST['pain_score'] ?? null;
$investigation_blood = $_POST['investigation_blood'] ?? null;
$investigation_xray = $_POST['investigation_xray'] ?? null;
$investigation_culture = $_POST['investigation_culture'] ?? null;
$diagnosis = $_POST['diagnosis'] ?? null;
$wound_types_combined = isset($_POST['wound_types']) ? implode(", ", $_POST['wound_types']) : null;

$lengths = $_POST['lengths'] ?? [];
$widths = $_POST['widths'] ?? [];
$depths = $_POST['depths'] ?? [];
$wound_type = $_POST['wound_type'] ?? [];
$wound_location = $_POST['wound_location'] ?? [];
$wound_size = $_POST['wound_size'] ?? [];
$wound_description = $_POST['wound_description'] ?? [];
$wound_files = $_FILES['wound_files'] ?? null;

// Pad arrays to ensure 6 entries
$lengths = array_pad($lengths, 6, null);
$widths = array_pad($widths, 6, null);
$depths = array_pad($depths, 6, null);
$wound_type = array_pad($wound_type, 6, null);
$wound_location = array_pad($wound_location, 6, null);
$wound_size = array_pad($wound_size, 6, null);
$wound_description = array_pad($wound_description, 6, null);

// Process uploaded images
$images = array_fill(0, 6, null);
for ($i = 0; $i < 6; $i++) {
    if (isset($wound_files['tmp_name'][$i]) && is_uploaded_file($wound_files['tmp_name'][$i])) {
        $images[$i] = file_get_contents($wound_files['tmp_name'][$i]);
    }
}

// Prepare SQL
$sql = "INSERT INTO visit (
    ic, visit_date, visit_time, chief_complaint, history_illness, blood_pressure,
    heart_rate, temperature, spo2, rbs, pain_score,
    investigation_blood, investigation_xray, investigation_culture,
    diagnosis, wound_types,
    length1, length2, length3, length4, length5, length6,
    width1, width2, width3, width4, width5, width6,
    depth1, depth2, depth3, depth4, depth5, depth6,
    wound_type1, wound_type2, wound_type3, wound_type4, wound_type5, wound_type6,
    wound_location1, wound_location2, wound_location3, wound_location4, wound_location5, wound_location6,
    wound_size1, wound_size2, wound_size3, wound_size4, wound_size5, wound_size6,
    wound_description1, wound_description2, wound_description3, wound_description4, wound_description5, wound_description6,
    images1, images2, images3, images4, images5, images6
) VALUES (
    ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?,
    ?, ?, ?, ?, ?, ?
)";

$stmt = $mysqli->prepare($sql);
if (!$stmt) {
    die("Prepare failed: " . $mysqli->error);
}

// Define the bind types
$types =
    "ssssssiiiii" .   // 11
    "sss" .           // 3
    "ss" .            // 2
    str_repeat("d", 6) .  // lengths
    str_repeat("d", 6) .  // widths
    str_repeat("d", 6) .  // depths
    str_repeat("s", 6) .  // wound_type
    str_repeat("s", 6) .  // wound_location
    str_repeat("s", 6) .  // wound_size
    str_repeat("s", 6) .  // wound_description
    str_repeat("b", 6);   // images (blobs)

// Merge all variables
$params = array_merge(
    [
        $ic,
        $visit_date,
        $visit_time,
        $chief_complaint,
        $history_illness,
        $blood_pressure,
        (int)$heart_rate,
        (float)$temperature,
        (int)$spo2,
        (int)$rbs,
        (int)$pain_score,
        $investigation_blood,
        $investigation_xray,
        $investigation_culture,
        $diagnosis,
        $wound_types_combined
    ],
    $lengths,
    $widths,
    $depths,
    $wound_type,
    $wound_location,
    $wound_size,
    $wound_description,
    $images
);

// Bind the parameters
$stmt->bind_param($types, ...$params);

// Send the blob data
for ($i = 0; $i < 6; $i++) {
    if ($images[$i] !== null) {
        $stmt->send_long_data(58 + $i, $images[$i]); // BLOBs start at index 58
    }
}

// Execute
if ($stmt->execute()) {
    // Update patient status using the same connection ($mysqli)
    $update = $mysqli->prepare("UPDATE patient SET status = 'completed' WHERE ic = ?");
    if ($update) {
        $update->bind_param("s", $ic);
        $update->execute();
        $update->close();
    }

    echo "<script>alert('Visit saved successfully.'); window.location.href='patient_visit.php';</script>";
} else {
    echo "<script>alert('Error saving visit: " . addslashes($stmt->error) . "'); window.location.href='patient_visit.php';</script>";
}



$stmt->close();
$mysqli->close();
