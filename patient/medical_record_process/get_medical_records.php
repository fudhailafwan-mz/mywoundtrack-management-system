<?php
session_start();
include '../../connect.php';

// Check if required parameters are set
if (!isset($_GET['patient_id']) || !isset($_GET['date']) || !isset($_GET['record_id'])) {
    echo '<p class="text-red-500">Missing required parameters</p>';
    exit();
}

$patient_id = $_GET['patient_id'];
$date = $_GET['date'];
$record_id = $_GET['record_id'];

// Get specific medical record by ID
$query = "SELECT mr.*, p.patient_name, p.ic, d.doctor_name 
          FROM medical_record mr 
          JOIN patient p ON mr.patient_id = p.patient_id 
          JOIN doctor d ON mr.doctor_id = d.doctor_id
          WHERE mr.id = ? AND mr.patient_id = ? AND mr.date = ?";

$stmt = $conn->prepare($query);
$stmt->bind_param("iis", $record_id, $patient_id, $date);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo '<div class="space-y-6">';
        
        // Patient Information Section
        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">PATIENT INFORMATION</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">IC NUMBER</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['ic']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">DIABETES STATUS</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['diabetes_status']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        echo '</div>';
        echo '</div>';

        // Wound Information Section
        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND INFORMATION</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">WOUND TYPE</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['wound_type']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">GENERAL WOUND AREA</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['general_wound_area']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">SPECIFIC WOUND AREA</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['specific_wound_area']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">DATE</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['date']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        echo '</div>';
        echo '</div>';

        // Wound Size Section
        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND SIZE (CM)</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-3 gap-4">';
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">LENGTH</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['length']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">WIDTH</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['width']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">DEPTH</label>';
        echo '<input type="text" value="' . htmlspecialchars($row['depth']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
        echo '</div>';
        echo '</div>';
        echo '</div>';

        // Wound Tissue Type Section
        echo '<div class="bg-gray-50 p-4 rounded-lg">';
        echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">WOUND TISSUE TYPE (%)</h3>';
        echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">NECROTIC TISSUE (BLACK)</label>';
        echo '<div class="flex items-center">';
        echo '<input type="text" value="' . htmlspecialchars($row['necrotic']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100 w-full">';
        echo '<span class="ml-2 text-gray-600">%</span>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">SLOUGH (YELLOW)</label>';
        echo '<div class="flex items-center">';
        echo '<input type="text" value="' . htmlspecialchars($row['slough']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100 w-full">';
        echo '<span class="ml-2 text-gray-600">%</span>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">GRANULATION TISSUE (RED)</label>';
        echo '<div class="flex items-center">';
        echo '<input type="text" value="' . htmlspecialchars($row['granulation']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100 w-full">';
        echo '<span class="ml-2 text-gray-600">%</span>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="flex flex-col">';
        echo '<label class="text-gray-700 text-sm font-medium mb-1">EPITHELIAL TISSUE (PINK)</label>';
        echo '<div class="flex items-center">';
        echo '<input type="text" value="' . htmlspecialchars($row['epithelial']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100 w-full">';
        echo '<span class="ml-2 text-gray-600">%</span>';
        echo '</div>';
        echo '</div>';
        echo '</div>';
        echo '</div>';

        // Additional Information Section
        echo '<div class="bg-gray-50 p-4 rounded-lg">';
          echo '<h3 class="text-lg sm:text-xl font-semibold text-[#2a2185] mb-4">ADDITIONAL INFORMATION</h3>';
          echo '<div class="grid grid-cols-1 md:grid-cols-2 gap-4">';
            echo '<div class="flex flex-col">';
              echo '<label class="text-gray-700 text-sm font-medium mb-1">EXUDATE LEVEL</label>';
              echo '<input type="text" value="' . htmlspecialchars($row['exudate_level']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
            echo '</div>';
        
            echo '<div class="flex flex-col">';
              echo '<label class="text-gray-700 text-sm font-medium mb-1">INFECTED WOUND</label>';
              echo '<input type="text" value="' . htmlspecialchars($row['infected']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
            echo '</div>';
        
            echo '<div class="flex flex-col">';
              echo '<label class="text-gray-700 text-sm font-medium mb-1">CLEANING FLUID</label>';
              echo '<input type="text" value="' . htmlspecialchars($row['cleaning_solution']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
            echo '</div>';
        
            echo '<div class="flex flex-col">';
              echo '<label class="text-gray-700 text-sm font-medium mb-1">CLEANING MATERIAL</label>';
              echo '<input type="text" value="' . htmlspecialchars($row['dressing_material']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
            echo '</div>';
        
            echo '<div class="flex flex-col">';
              echo '<label class="text-gray-700 text-sm font-medium mb-1">TREATMENT PLAN</label>';
              echo '<input type="text" value="' . htmlspecialchars($row['next_plan']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
            echo '</div>';
            echo '<div class="flex flex-col">';
              echo '<label class="text-gray-700 text-sm font-medium mb-1">DOCTOR</label>';
              echo '<input type="text" value="' . htmlspecialchars($row['doctor_name']) . '" readonly class="border border-gray-300 rounded-md px-4 py-2 bg-gray-100">';
            echo '</div>';
        
        // Wound Image
        if (!empty($row['wound_image'])) {
            echo '<div class="flex flex-col col-span-2">';
            echo '<label class="text-gray-700 text-sm font-medium mb-1">WOUND IMAGE</label>';
            echo '<img src="../uploads/medical_records/' . htmlspecialchars($row['wound_image']) . '" alt="Wound Image" class="max-w-full h-auto rounded-lg">';
            echo '</div>';
        }
        echo '</div>';
        echo '</div>';
        echo '</div>';
        
        echo '</div>';
    }
} else {
    echo '<p class="text-center text-gray-500">No medical records found.</p>';
}
?> 