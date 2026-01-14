<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Database connection
$servername = "sql207.infinityfree.com";
$username   = "if0_39907436";
$password   = "nithish78";
$database   = "if0_39907436_nithish";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// Get form data
$email = trim($_POST['email'] ?? '');
$pwd   = trim($_POST['password'] ?? '');

// 1️⃣ Basic input validation
if (empty($email) || empty($pwd)) {
    $_SESSION['error'] = "Please enter both email and password.";
    header("Location: student_login.php");
    exit();
}

// 2️⃣ Check email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = "Invalid email format.";
    header("Location: student_login.php");
    exit();
}

// 3️⃣ First check in ADMIN table
$adminQuery = $con->prepare("SELECT email, password, image FROM admin WHERE email=?");
$adminQuery->bind_param("s", $email);
$adminQuery->execute();
$adminResult = $adminQuery->get_result();

if ($adminResult->num_rows === 1) {
    $admin = $adminResult->fetch_assoc();

    // Plain text password check (you can replace with password_verify)
    if ($pwd === $admin['password']) {
        // Set session
        $_SESSION['loggedin'] = true;
        $_SESSION['role'] = 'admin';
        $_SESSION['email'] = $admin['email'];
        $_SESSION['image'] = $admin['image'];

        // Set cookies (valid for 7 days)
        setcookie("email", $admin['email'], time() + (86400 * 7), "/");
        setcookie("role", "admin", time() + (86400 * 7), "/");

        header("Location: admin.php");
        exit();
    } else {
        $_SESSION['error'] = "Incorrect password.";
        header("Location: student_login.php");
        exit();
    }
}

// 4️⃣ If not admin, check in STUDENT table
$studentQuery = $con->prepare("SELECT email, password, image FROM student WHERE email=?");
$studentQuery->bind_param("s", $email);
$studentQuery->execute();
$studentResult = $studentQuery->get_result();

if ($studentResult->num_rows === 1) {
    $student = $studentResult->fetch_assoc();

    if ($pwd === $student['password']) {
        // Set session
        $_SESSION['loggedin'] = true;
        $_SESSION['role'] = 'student';
        $_SESSION['email'] = $student['email'];
        $_SESSION['image'] = $student['image'];

        // Set cookies (valid for 7 days)
        setcookie("email", $student['email'], time() + (86400 * 7), "/");
        setcookie("role", "student", time() + (86400 * 7), "/");

        header("Location: student_dashboard.php");
        exit();
    } else {
        $_SESSION['error'] = "Incorrect password.";
        header("Location: student_login.php");
        exit();
    }
}

// 5️⃣ If not found in either table
$_SESSION['error'] = "No account found with that email.";
header("Location: student_login.php");
exit();
?>
