<?php
include('../connect.php'); // adjust path as needed

if (isset($_GET['record_id'])) {
    $record_id = intval($_GET['record_id']);

    $stmt = $conn->prepare("SELECT wound_image FROM medical_record WHERE id = ?");
    $stmt->bind_param("i", $record_id);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($imageData);
        $stmt->fetch();

        // Output image
        header("Content-Type: image/jpeg"); // or image/png if needed
        echo $imageData;
    } else {
        http_response_code(404);
        echo "Image not found.";
    }

    $stmt->close();
    $conn->close();
} else {
    http_response_code(400);
    echo "No record ID provided.";
}
?>
