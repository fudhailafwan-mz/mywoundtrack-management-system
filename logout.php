<?php
session_start(); // Start the session

// Destroy the session
session_unset(); // Remove all session variables
session_destroy(); // Destroy the session

// Redirect the user to the home page after logging out
header("Location: ./pages/home.php");
exit();
?>