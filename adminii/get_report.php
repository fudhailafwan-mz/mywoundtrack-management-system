<?php
require '../connect.php';

if (isset($_GET['patient_id'])) {
  $patient_id = intval($_GET['patient_id']);
  
  // Debug: Print the query and patient_id
  echo "<!-- Debug: patient_id = " . $patient_id . " -->\n";
  
  $stmt = $conn->prepare("SELECT * FROM wound_assessment WHERE patient_id = ?");
  $stmt->bind_param("i", $patient_id);
  $stmt->execute();
  $result = $stmt->get_result();

  // Debug: Check if we got any results
  echo "<!-- Debug: Number of rows = " . $result->num_rows . " -->\n";

  if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        // Debug: Print the raw data
        echo "<!-- Debug: Raw data = " . print_r($row, true) . " -->\n";
        
        echo '<div class="space-y-6 mb-8">
                <!-- Basic Information -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3">Basic Information</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium text-gray-600">Assessment Date</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['assessment_date'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Current Dressing</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['current_dressing'] ?? 'Not recorded') . '</p>
                        </div>
                    </div>
                </div>

                <!-- Health Status -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3">Health Status</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium text-gray-600">Diabetes Status</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['diabetes_status'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Diabetes Value</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['diabetes_value'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Hypertension Status</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['hypertension_status'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Peripheral Venous</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['peripheral_venous'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">BMI</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['BMI'] ?? 'Not recorded') . '</p>
                        </div>
                    </div>
                </div>

                <!-- Medical History -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3">Medical History</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <p class="font-medium text-gray-600">Autoimmune Disease</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['autoimmune_disease'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Cancer/Malignancy</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['cancer_malignancy'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Smoker</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['smoker'] ?? 'Not recorded') . '</p>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Other Disease</p>
                            <p class="text-gray-800">' . htmlspecialchars($row['other_disease'] ?? 'Not recorded') . '</p>
                        </div>
                    </div>
                </div>

                <!-- Detailed History -->
                <div class="bg-gray-50 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold mb-3">Detailed History</h3>
                    <div class="space-y-4">
                        <div>
                            <p class="font-medium text-gray-600">Medication History</p>
                            <div class="mt-2 p-3 bg-white rounded border border-gray-200">
                                <p class="text-gray-800 whitespace-pre-wrap">' . nl2br(htmlspecialchars($row['medication_history'] ?? 'Not recorded')) . '</p>
                            </div>
                        </div>
                        <div>
                            <p class="font-medium text-gray-600">Social History</p>
                            <div class="mt-2 p-3 bg-white rounded border border-gray-200">
                                <p class="text-gray-800 whitespace-pre-wrap">' . nl2br(htmlspecialchars($row['social_history'] ?? 'Not recorded')) . '</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>';
    }
  } else {
    echo '<div class="text-center py-4">No report found for this patient.</div>';
  }

  $stmt->close();
  $conn->close();
} else {
  echo '<div class="text-center py-4">Invalid request.</div>';
}
?>
