<?php
session_start();
include '../../connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'administrator') {
    die("Unauthorized access");
}

if (!isset($_GET['patient_id'])) {
    die("Patient ID not provided");
}

$patient_id = $_GET['patient_id'];
$selected_date = isset($_GET['date']) ? $_GET['date'] : '';

// Get patient's medical records with optional date filter
$query = "SELECT mr.*, p.patient_name, p.ic, p.phone_number, d.doctor_name
          FROM medical_record mr 
          JOIN patient p ON mr.patient_id = p.patient_id
          JOIN doctor d ON mr.doctor_id = d.doctor_id
          WHERE mr.patient_id = ?";
$params = [$patient_id];
$types = "i";

if (!empty($selected_date)) {
    $query .= " AND mr.date = ?";
    $params[] = $selected_date;
    $types .= "s";
}

$query .= " ORDER BY mr.date DESC";

$stmt = $conn->prepare($query);
$stmt->bind_param($types, ...$params);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $record = $result->fetch_assoc();
    ?>
    <div class="space-y-6">
        <!-- Patient Information -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-[#2a2185] mb-4">PATIENT INFORMATION</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Patient Name</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['patient_name']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">IC Number</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['ic']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Phone Number</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['phone_number']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Date</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['date']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
            </div>
        </div>

        <!-- Medical Information -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-[#2a2185] mb-4">MEDICAL INFORMATION</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Diabetes Status</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['diabetes_status']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Wound Type</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['wound_type']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">General Wound Area</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['general_wound_area']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Specific Wound Area</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['specific_wound_area']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
            </div>
        </div>

        <!-- Wound Measurements -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-[#2a2185] mb-4">WOUND MEASUREMENTS (CM)</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Length</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['length']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Width</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['width']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Depth</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['depth']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
            </div>
        </div>

        <!-- Wound Tissue Type -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-[#2a2185] mb-4">WOUND TISSUE TYPE (%)</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Necrotic Tissue (Black)</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['necrotic']); ?>%" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Slough (Yellow)</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['slough']); ?>%" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Granulation Tissue (Red)</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['granulation']); ?>%" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Epithelial Tissue (Pink)</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['epithelial']); ?>%" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
            </div>
        </div>

        <!-- Additional Information -->
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-[#2a2185] mb-4">ADDITIONAL INFORMATION</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <p class="text-sm text-gray-600">Exudate Level</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['exudate_level']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Infected Wound</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['infected']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Cleaning Solution</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['cleaning_solution']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Dressing Material</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['dressing_material']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Next Plan</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['next_plan']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Doctor</p>
                    <input type="text" value="<?php echo htmlspecialchars($record['doctor_name']); ?>" class="w-full p-2 border rounded bg-gray-50" readonly>
                </div>
            </div>
        </div>

        <?php if (!empty($record['wound_image'])): ?>
        <div class="bg-gray-50 p-4 rounded-lg">
            <h3 class="text-lg font-semibold text-[#2a2185] mb-4">WOUND IMAGE</h3>
            <div class="flex justify-center">
                <img src="../uploads/medical_records/<?php echo htmlspecialchars($record['wound_image']); ?>" 
                     alt="Wound Image" 
                     class="max-w-full h-auto rounded-lg shadow-md">
            </div>
        </div>
        <?php endif; ?>
    </div>
    <?php
} else {
    echo "<p class='text-center text-gray-500'>No medical records found for this patient.</p>";
}
?>