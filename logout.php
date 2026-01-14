<?php
session_start();

// Determine redirect page based on role
$redirect = 'index.php'; // Default fallback
if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'student') {
        $redirect = 'student_login.php';
    } elseif ($_SESSION['role'] === 'admin') {
        $redirect = 'admin_login.php';
    }
}

// Clear all session data
$_SESSION = [];

// Destroy the session
session_destroy();

// Redirect to appropriate login page
header("Location: $redirect");
exit();
?>
