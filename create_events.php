<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Admin session setup from cookies
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])) {
    $_SESSION['user_id']   = $_COOKIE['user_id'];
    $_SESSION['user_name'] = $_COOKIE['user_name'] ?? '';
    $_SESSION['role']      = $_COOKIE['role'] ?? '';
    $_SESSION['email']     = $_COOKIE['email'] ?? '';
    $_SESSION['loggedin']  = true;
}

// ✅ Role check
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// ✅ DB connection
$con = new mysqli("sql207.infinityfree.com", "if0_39907436", "nithish78", "if0_39907436_nithish");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// ✅ Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name']);
    $date = $_POST['date'];
    $description = trim($_POST['description']);

    $imagePath = null;
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $filename = time() . '_' . basename($_FILES['image']['name']);
        $imagePath = $targetDir . $filename;

        if (!move_uploaded_file($_FILES['image']['tmp_name'], $imagePath)) {
            $imagePath = null;
        }
    }

    // ✅ Insert new event
    $stmt = $con->prepare("INSERT INTO events (event_name, event_date, description, image) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $name, $date, $description, $imagePath);
    $stmt->execute();
    $stmt->close();

    // ✅ Notify all students
    $students = $con->query("SELECT email FROM student");
    while ($s = $students->fetch_assoc()) {
        $student_email = $s['email'];
        $title = "New Event: $name";
        $msg = "A new event '$name' is scheduled on $date. Don't forget to register!";
        $notif = $con->prepare("INSERT INTO notifications (student_email, title, message) VALUES (?, ?, ?)");
        $notif->bind_param("sss", $student_email, $title, $msg);
        $notif->execute();
        $notif->close();
    }

    header("Location: admin.php?msg=created");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Create New Event</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* { margin: 0; padding: 0; box-sizing: border-box; }
body {
    font-family: 'Poppins', sans-serif;
    background: linear-gradient(135deg, #4F46E5, #0EA5E9);
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}
.container {
    background: #ffffff;
    padding: 40px 30px;
    border-radius: 20px;
    width: 420px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.8s ease-in-out;
}
@keyframes fadeIn {
    0% {opacity: 0; transform: translateY(-20px);}
    100% {opacity: 1; transform: translateY(0);}
}
h2 {
    text-align: center;
    color: #1E3A8A;
    font-size: 26px;
    margin-bottom: 25px;
}
label {
    display: block;
    margin-bottom: 6px;
    font-weight: 600;
    color: #374151;
}
input[type="text"], input[type="date"], textarea, input[type="file"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 18px;
    border-radius: 12px;
    border: 1px solid #D1D5DB;
    font-size: 15px;
    transition: all 0.3s ease;
}
input:focus, textarea:focus {
    outline: none;
    border-color: #4F46E5;
    box-shadow: 0 0 8px rgba(79,70,229,0.3);
}
textarea { resize: vertical; }
button {
    width: 100%;
    padding: 14px;
    background: linear-gradient(90deg, #4F46E5, #0EA5E9);
    color: #fff;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: 0.3s;
}
button:hover {
    background: linear-gradient(90deg, #0EA5E9, #4F46E5);
    transform: translateY(-2px);
}
a.back {
    display: block;
    margin-top: 20px;
    text-align: center;
    text-decoration: none;
    color: #4F46E5;
    font-weight: 500;
}
a.back:hover {
    text-decoration: underline;
}
</style>
</head>
<body>

<div class="container">
    <h2>Create New Event</h2>

    <form method="post" enctype="multipart/form-data">
        <label>Event Name</label>
        <input type="text" name="name" required placeholder="Enter event name">

        <label>Date</label>
        <input type="date" name="date" required>

        <label>Description</label>
        <textarea name="description" rows="4" required placeholder="Enter event details"></textarea>

        <label>Event Image (optional)</label>
        <input type="file" name="image" accept="image/*">

        <button type="submit">Create Event</button>
        <a class="back" href="admin.php">← Back to Home Page</a>
    </form>
</div>

</body>
</html>
