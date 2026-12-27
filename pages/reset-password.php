<?php
session_start();

include '../connect.php'; // Include the database connection file

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['resetPassword'])) {
    // Retrieve input values
    $username = trim($_POST['username']);
    $newPassword = trim($_POST['new_password']);
    $confirmPassword = trim($_POST['confirm_password']);

    // Validate input
    if (empty($username) || empty($newPassword) || empty($confirmPassword)) {
        $_SESSION['error_message'] = 'All fields are required.';
        header('Location: reset-password.php');
        exit;
    }

    if ($newPassword !== $confirmPassword) {
        $_SESSION['error_message'] = 'Passwords do not match.';
        header('Location: reset-password.php');
        exit;
    }

    // Query the `patient` table for the username
    $query = "SELECT * FROM patient WHERE username = ?";
    $stmt = $conn->prepare($query);
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows === 0) {
        $_SESSION['error_message'] = 'Username does not exist.';
        header('Location: reset-password.php');
        exit;
    }

    // Update the password in the `patient` table
    $hashedPassword = password_hash($newPassword, PASSWORD_BCRYPT);
    $updateQuery = "UPDATE patient SET password = ? WHERE username = ?";
    $updateStmt = $conn->prepare($updateQuery);
    $updateStmt->bind_param('ss', $hashedPassword, $username);

    if ($updateStmt->execute()) {
        $_SESSION['success_message'] = 'Password reset successfully. Please log in.';
        header('Location: login.php');
        exit;
    } else {
        $_SESSION['error_message'] = 'Failed to reset password. Please try again.';
        header('Location: reset-password.php');
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password</title>
    
    <style>
        body {
    font-family: 'Bebas Neue', cursive, sans-serif;
    margin: 0;
    padding: 0;
    background-color: #f3f4f6;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

.container {
    width: 100%;
    max-width: 380px;
    background: white;
    padding: 25px;
    border-radius: 12px;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    text-align: center;
    margin: 0 20px; /* Ensures responsiveness on smaller screens */
}

.reset-section h1 {
    margin-bottom: 25px;
    color: #333;
    font-size: 24px;
    font-weight: bold;
}

.reset-section p {
    color: red;
    font-size: 14px;
    margin-bottom: 20px;
}

.reset-section input {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    border: 1px solid #ccc;
    border-radius: 6px;
    font-size: 16px;
    box-sizing: border-box; /* Ensures padding doesn't affect input width */
    transition: border 0.3s ease;
}

.reset-section input:focus {
    border-color: #4caf50;
    outline: none;
}

.reset-section .reset-btn {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    border: none;
    background-color: #4caf50;
    color: white;
    border-radius: 6px;
    font-size: 18px;
    cursor: pointer;
    transition: background-color 0.3s;
}

.reset-section .reset-btn:hover {
    background-color: #45a049;
}

    </style>
</head>
<body>
    <div class="container">
        <div class="reset-section">
            <h1>Reset Password</h1>
            <?php
            if (isset($_SESSION['error_message'])) {
                echo '<p>' . htmlspecialchars($_SESSION['error_message']) . '</p>';
                unset($_SESSION['error_message']);
            }
            ?>
            <form action="../pages/reset-password.php" method="POST">
                <input type="text" name="username" placeholder="Username" required aria-label="Username">
                <input type="password" name="new_password" placeholder="New Password" required aria-label="New Password">
                <input type="password" name="confirm_password" placeholder="Confirm New Password" required aria-label="Confirm New Password">
                <button type="submit" name="resetPassword" class="reset-btn">Reset Password</button>
            </form>
        </div>
    </div>
</body>
</html>
