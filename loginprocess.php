<?php
session_start();
include 'studentConnection.php';

$username = $_POST['username'] ?? '';
$password = $_POST['password'] ?? '';

if (!$username || !$password) {
    die('Please enter username and password.');
}

// Assuming the 'account' table has columns: userID, username, password, fname, lname, section
$sql = "SELECT * FROM account WHERE userID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $username);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $user = $result->fetch_assoc();

    // NOTE: In production, use password_verify($password, $user['password']);
    if ($password === $user['password']) {
        // Save relevant data in session
        $_SESSION['userID'] = $username;
        $_SESSION['username'] = $user['username'];

        // Redirect to the student portal
        header('Location: StudentPortal.php');
        exit;
    } else {
        echo "Invalid username or password.";
    }
} else {
    echo "Invalid username or password.";
}
?>