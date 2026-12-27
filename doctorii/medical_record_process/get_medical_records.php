<?php
session_start();
include '../../connect.php';

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'doctor') {
    die("Unauthorized access");
}

if (!isset($_GET['patient_id']) || !isset($_GET['record_id'])) {
    die("Required parameters not provided");
}

$patient_id = $_GET['patient_id'];
$doctor_id = $_SESSION['user_id'];
$record_id = $_GET['record_id'];

$query = "SELECT mr.*, p.patient_name, p.ic 
          FROM medical_record mr 
          JOIN patient p ON mr.patient_id = p.patient_id 
          WHERE mr.id = ? AND mr.patient_id = ? AND mr.doctor_id = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iii", $record_id, $patient_id, $doctor_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        function checkmark($val) {
            return $val ? '✅' : '❌';
        }

        echo '<div class="space-y-6">';

        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">PATIENT INFORMATION</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
        echo '<input type="text" value="' . htmlspecialchars($row['patient_name']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['ic']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['diabetes_status']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '</div></div>';

        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND INFORMATION</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
        echo '<input type="text" value="' . htmlspecialchars($row['wound_type']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['general_wound_area']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['specific_wound_area']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['date']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '</div></div>';

        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg font-semibold text-[#2a2185] mb-4">WOUND SIZE (CM)</h3>';
        echo '<div class="grid grid-cols-3 gap-4">';
        echo '<input type="text" value="' . htmlspecialchars($row['length']) . ' cm" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['width']) . ' cm" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="' . htmlspecialchars($row['depth']) . ' cm" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '</div></div>';

        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg font-semibold text-[#2a2185] mb-4">WOUND TISSUE TYPE (%)</h3>';
        echo '<div class="grid grid-cols-2 gap-4">';
        echo '<input type="text" value="Necrotic: ' . htmlspecialchars($row['necrotic']) . '%" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Slough: ' . htmlspecialchars($row['slough']) . '%" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Granulation: ' . htmlspecialchars($row['granulation']) . '%" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Epithelial: ' . htmlspecialchars($row['epithelial']) . '%" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '</div></div>';

        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg font-semibold text-[#2a2185] mb-4">ADDITIONAL INFORMATION</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
        echo '<input type="text" value="Exudate (Dry): ' . htmlspecialchars($row['ExudateDRY']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Exudate Level: ' . htmlspecialchars($row['exudate_level']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Infected: ' . htmlspecialchars($row['infected']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Cleaning Solution: ' . htmlspecialchars($row['cleaning_solution']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Cleaning Material: ' . htmlspecialchars($row['dressing_material']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Treatment Plan: ' . htmlspecialchars($row['next_plan']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';
        echo '<input type="text" value="Cleaned By: ' . htmlspecialchars($row['cleaned_by']) . '" readonly class="border rounded px-4 py-2 bg-gray-100">';

        echo '<div><strong>Wound Edges:</strong><br>';
        echo 'Healthy: ' . checkmark($row['wound_edge_healthy']) . ', ';
        echo 'Dehydration: ' . checkmark($row['wound_edge_dehydration']) . ', ';
        echo 'Rolled: ' . checkmark($row['wound_edge_rolled']) . ', ';
        echo 'Maceration: ' . checkmark($row['wound_edge_maceration']) . ', ';
        echo 'Undermining: ' . checkmark($row['wound_edge_undermining']) . '</div>';

        echo '<div><strong>Periwound Signs:</strong><br>';
        echo 'Healthy: ' . checkmark($row['periwound_healthy']) . ', ';
        echo 'Maceration: ' . checkmark($row['periwound_maceration']) . ', ';
        echo 'Excoriation: ' . checkmark($row['periwound_excoriation']) . ', ';
        echo 'Dry: ' . checkmark($row['periwound_dry']) . ', ';
        echo 'Hyperkeratosis: ' . checkmark($row['periwound_hyperkeratosis']) . ', ';
        echo 'Callus: ' . checkmark($row['periwound_callus']) . ', ';
        echo 'Eczema: ' . checkmark($row['periwound_eczema']) . '</div>';

        if (!empty($row['wound_image'])) {
            echo '<div class="flex flex-col col-span-2">';
            echo '<label class="text-gray-700 text-sm font-medium mb-1">WOUND IMAGE</label>';
            echo '<img src="../uploads/medical_records/' . htmlspecialchars($row['wound_image']) . '" alt="Wound Image" class="max-w-full h-auto rounded-lg">';
            echo '</div>';
        }

        echo '</div></div>';
    }
} else {
    echo '<p class="text-center text-gray-500">No medical records found.</p>';
}
?>