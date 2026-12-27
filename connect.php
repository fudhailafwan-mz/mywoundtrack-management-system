<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "woundscare";
$port = 3307; // <-- Add this!

// Establish a connection
$conn = new mysqli($host, $user, $pass, $db, $port);

// Check for errors
if ($conn->connect_error) {
    die("Failed to connect to the database: " . $conn->connect_error);
}
?>
