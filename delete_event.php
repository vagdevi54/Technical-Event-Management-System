<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Admin check
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])) {
    $_SESSION['user_id']   = $_COOKIE['user_id'];
    $_SESSION['user_name'] = $_COOKIE['user_name'] ?? '';
    $_SESSION['role']      = $_COOKIE['role'] ?? '';
    $_SESSION['email']     = $_COOKIE['email'] ?? '';
    $_SESSION['loggedin']  = true;
}

// Admin check
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

$servername = "sql207.infinityfree.com";
$username   = "if0_39907436";
$password   = "nithish78";
$database   = "if0_39907436_nithish";

$con = new mysqli($servername, $username, $password, $database);
if($con->connect_error) die("Connection failed: " . $con->connect_error);

// Delete specific event
if(isset($_GET['id']) && is_numeric($_GET['id'])){
    $id = intval($_GET['id']);
    $stmt = $con->prepare("DELETE FROM events WHERE id = ?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: admin.php?msg=deleted");
    exit();
} else {
    header("Location: admin.php?msg=error");
    exit();
}
?>
