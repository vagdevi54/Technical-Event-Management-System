<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Database connection
$servername = "sql207.infinityfree.com";
$username   = "if0_39907436";
$password   = "nithish78";
$database   = "if0_39907436_nithish";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// ✅ Get form data
$email = trim($_POST['email'] ?? '');
$pwd   = $_POST['password'] ?? '';

if (empty($email) || empty($pwd)) {
    $_SESSION['error'] = "All fields are required.";
    header("Location: student_reg.php");
    exit();
}

// ✅ Check if email already exists in student table
$stmt = $con->prepare("SELECT email FROM student WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $_SESSION['error'] = "Email already registered.";
    header("Location: student_reg.php");
    exit();
}

// ✅ Insert new student (plain password — you can hash later)
$stmt = $con->prepare("INSERT INTO student (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $pwd);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful. Please login.";
    header("Location: student_login.php");
    exit();
} else {
    $_SESSION['error'] = "Registration failed. Try again.";
    header("Location: student_reg.php");
    exit();
}

$stmt->close();
$con->close();
?>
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

// Get role from form
$role = $_POST['role'] ?? '';

// Get form data
$email = trim($_POST['email'] ?? '');
$pwd   = $_POST['password'] ?? '';

if (empty($email) || empty($pwd)) {
    $_SESSION['error'] = "All fields are required.";
    header("Location: " . ($role === 'admin' ? 'admin_reg.php' : 'student_reg.php'));
    exit();
}

// Choose table
if ($role === 'admin') {
    $table = 'admin';
    $redirect = 'admin_reg.php';
    $login_redirect = 'admin_login.php';
} elseif ($role === 'student') {
    $table = 'student';
    $redirect = 'student_reg.php';
    $login_redirect = 'student_login.php';
} else {
    $_SESSION['error'] = "Invalid role.";
    header("Location: index.html");
    exit();
}

// Check if email already exists
$stmt = $con->prepare("SELECT email FROM $table WHERE email=?");
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows > 0) {
    $_SESSION['error'] = "Email already registered.";
    header("Location: $redirect");
    exit();
}

// Insert new user (plain text password)
$stmt = $con->prepare("INSERT INTO $table (email, password) VALUES (?, ?)");
$stmt->bind_param("ss", $email, $pwd);

if ($stmt->execute()) {
    $_SESSION['success'] = "Registration successful. Please login.";
    header("Location: $login_redirect");
    exit();
} else {
    $_SESSION['error'] = "Registration failed. Try again.";
    header("Location: $redirect");
    exit();
}

$stmt->close();
$con->close();
?>
