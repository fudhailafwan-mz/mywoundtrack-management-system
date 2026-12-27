<?php
require '../connect.php';

if (isset($_GET['patient_id'])) {
  $patient_id = $_GET['patient_id'];

  // Step 1: Get IC from patient table
  $stmt_ic = $conn->prepare("SELECT ic FROM patient WHERE patient_id = ?");
  $stmt_ic->bind_param("i", $patient_id);
  $stmt_ic->execute();
  $result_ic = $stmt_ic->get_result();

  if ($result_ic->num_rows === 0) {
    echo '<div class="text-center py-4">No patient found with this ID.</div>';
    exit;
  }

  $ic = $result_ic->fetch_assoc()['ic'];
  $stmt_ic->close();

  // Step 2: Get latest visit using IC
  $stmt = $conn->prepare("SELECT * FROM visit WHERE ic = ? ORDER BY visit_date DESC, visit_time DESC LIMIT 1");
  $stmt->bind_param("s", $ic);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 0) {
    echo '<div class="text-center py-4">No visit report found for this patient.</div>';
    exit;
  }

  $row = $result->fetch_assoc();
  $stmt->close();
  $conn->close();

  echo '<div class="space-y-6 mb-8">';

  // Patient Check & Visit Info
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Patient Check</h3>
          <p><strong>IC:</strong> ' . htmlspecialchars($row['ic']) . '</p>
        </div>';

  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Visit Information</h3>
          <p><strong>Date:</strong> ' . htmlspecialchars($row['visit_date']) . '</p>
          <p><strong>Time:</strong> ' . htmlspecialchars($row['visit_time']) . '</p>
        </div>';

  // Patient History
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Patient History</h3>
          <p><strong>Chief Complaint:</strong> ' . nl2br(htmlspecialchars($row['chief_complaint'])) . '</p>
          <p><strong>History of Present Illness:</strong> ' . nl2br(htmlspecialchars($row['history_illness'])) . '</p>
        </div>';

  // Vital Signs
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Vital Signs</h3>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">';

  $vitals = [
    'blood_pressure' => 'Blood Pressure',
    'heart_rate' => 'Heart Rate',
    'temperature' => 'Temperature',
    'spo2' => 'SpO2',
    'rbs' => 'RBS',
    'pain_score' => 'Pain Score'
  ];
  foreach ($vitals as $key => $label) {
    echo '<div><strong>' . $label . ':</strong> ' . htmlspecialchars($row[$key]) . '</div>';
  }

  echo '</div></div>';

  // Wound Types
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Wound Types</h3>
          <p>' . htmlspecialchars($row['wound_types']) . '</p>
        </div>';

  // Investigation
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Investigation</h3>';
  echo '<p><strong>Blood:</strong> ' . htmlspecialchars($row['investigation_blood']) . '</p>';
  echo '<p><strong>X-ray:</strong> ' . htmlspecialchars($row['investigation_xray']) . '</p>';
  echo '<p><strong>Culture:</strong> ' . htmlspecialchars($row['investigation_culture']) . '</p>';
  echo '</div>';

  // Diagnosis
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Diagnosis</h3>
          <p>' . nl2br(htmlspecialchars($row['diagnosis'])) . '</p>
        </div>';

  // Wound Measurement Table
  echo '<div class="bg-gray-50 p-4 rounded-lg overflow-x-auto">
          <h3 class="text-lg font-semibold mb-3">Wound Measurements</h3>';
  echo '<table class="min-w-full border border-gray-300 text-center text-sm">
          <thead>
            <tr class="bg-gray-100">
              <th class="border px-2 py-2">#</th>
              <th class="border px-2 py-2">Length (cm)</th>
              <th class="border px-2 py-2">Width (cm)</th>
              <th class="border px-2 py-2">Depth (cm)</th>
              <th class="border px-2 py-2">Type</th>
              <th class="border px-2 py-2">Location</th>
              <th class="border px-2 py-2">Size</th>
              <th class="border px-2 py-2">Description</th>
            </tr>
          </thead>
          <tbody>';
  for ($i = 1; $i <= 6; $i++) {
    echo '<tr>';
    echo '<td class="border px-2 py-2">' . $i . '</td>';
    echo '<td class="border px-2 py-2">' . htmlspecialchars($row['length' . $i]) . '</td>';
    echo '<td class="border px-2 py-2">' . htmlspecialchars($row['width' . $i]) . '</td>';
    echo '<td class="border px-2 py-2">' . htmlspecialchars($row['depth' . $i]) . '</td>';
    echo '<td class="border px-2 py-2">' . htmlspecialchars($row['wound_type' . $i]) . '</td>';
    echo '<td class="border px-2 py-2">' . htmlspecialchars($row['wound_location' . $i]) . '</td>';
    echo '<td class="border px-2 py-2">' . htmlspecialchars($row['wound_size' . $i]) . '</td>';
    echo '<td class="border px-2 py-2 text-left">' . nl2br(htmlspecialchars($row['wound_description' . $i])) . '</td>';
    echo '</tr>';
  }
  echo '</tbody></table></div>';

  // Wound Images
  echo '<div class="bg-gray-50 p-4 rounded-lg mb-4">
          <h3 class="text-lg font-semibold mb-3">Wound Images</h3>
          <div class="grid grid-cols-2 md:grid-cols-3 gap-4">';
  for ($i = 1; $i <= 6; $i++) {
    if (!empty($row["images$i"])) {
      $imageData = base64_encode($row["images$i"]);
      echo '<div><img src="data:image/jpeg;base64,' . $imageData . '" alt="Wound Image ' . $i . '" class="w-full h-auto border rounded shadow"></div>';
    }
  }
  echo '</div></div>';

  // Infectional Information (T-I-M-E Table)
  echo '<div class="bg-gray-50 p-4 rounded-lg">
          <h3 class="text-lg font-semibold mb-3">Infectional Information (T-I-M-E)</h3>
          <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 text-center text-sm">
              <thead>
                <tr class="bg-gray-100">
                  <th class="border px-2 py-2">T (Type)</th>
                  <th class="border px-2 py-2">I (Location)</th>
                  <th class="border px-2 py-2">M (Size)</th>
                  <th class="border px-2 py-2">E (Evaluation)</th>
                </tr>
              </thead>
              <tbody>';
  for ($i = 1; $i <= 6; $i++) {
    echo '<tr>
            <td class="border px-2 py-2">' . htmlspecialchars($row["wound_type$i"]) . '</td>
            <td class="border px-2 py-2">' . htmlspecialchars($row["wound_location$i"]) . '</td>
            <td class="border px-2 py-2">' . htmlspecialchars($row["wound_size$i"]) . '</td>
            <td class="border px-2 py-2 text-left">' . nl2br(htmlspecialchars($row["wound_description$i"])) . '</td>
          </tr>';
  }
  echo '</tbody></table></div></div>';

  echo '</div>'; // end of space-y-6
} else {
  echo '<div class="text-center py-4">Invalid request. Missing patient ID.</div>';
}
