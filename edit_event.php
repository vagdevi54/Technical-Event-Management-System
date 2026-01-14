<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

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

// Database connection
$servername = "sql207.infinityfree.com";
$username   = "if0_39907436";
$password   = "nithish78";
$database   = "if0_39907436_nithish";

$con = new mysqli($servername, $username, $password, $database);
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// Get event ID
if(!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: admin.php?msg=error");
    exit();
}
$id = intval($_GET['id']);

// Handle form submission
if(isset($_POST['update'])) {
    $name = $_POST['name'];
    $date = $_POST['date'];
    $description = $_POST['description'];

    // Handle image upload
    $imagePath = $_POST['current_image']; // Keep existing if no new image
    if(isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $targetDir = "uploads/";
        if(!is_dir($targetDir)) mkdir($targetDir, 0755, true);
        $filename = time() . "_" . basename($_FILES['image']['name']);
        $targetFile = $targetDir . $filename;
        if(move_uploaded_file($_FILES['image']['tmp_name'], $targetFile)){
            $imagePath = $targetFile;
        }
    }

    $stmt = $con->prepare("UPDATE events SET event_name=?, event_date=?, description=?, image=? WHERE id=?");
    $stmt->bind_param("ssssi", $name, $date, $description, $imagePath, $id);
    if($stmt->execute()){
        $stmt->close();
        header("Location: admin.php?msg=updated");
        exit();
    } else {
        die("Error updating event: " . $con->error);
    }
}

// Fetch event data
$stmt = $con->prepare("SELECT * FROM events WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
if($result->num_rows === 0){
    header("Location: admin.php?msg=error");
    exit();
}
$event = $result->fetch_assoc();
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Edit Event</title>
<style>
body { font-family: Arial, sans-serif; background:#f0f2f5; padding:30px; }
.container { max-width:600px; margin:auto; background:#fff; padding:20px; border-radius:10px; box-shadow:0 5px 15px rgba(0,0,0,0.1); }
h1 { text-align:center; margin-bottom:20px; }
form label { display:block; margin:10px 0 5px; font-weight:bold; }
form input[type=text], input[type=date], textarea { width:100%; padding:10px; margin-bottom:15px; border-radius:5px; border:1px solid #ccc; }
form button { padding:10px 20px; background:#27ae60; color:white; border:none; border-radius:5px; cursor:pointer; font-weight:bold; width:100%; }
img.preview { max-height:100px; margin-top:10px; border-radius:5px; }
</style>
</head>
<body>
<div class="container">
<h1>Edit Event</h1>
<form method="POST" enctype="multipart/form-data">
    <label>Event Name</label>
    <input type="text" name="name" value="<?= htmlspecialchars($event['event_name']) ?>" required>

    <label>Date</label>
    <input type="date" name="date" value="<?= $event['event_date'] ?>" required>

    <label>Description</label>
    <textarea name="description" rows="4" required><?= htmlspecialchars($event['description']) ?></textarea>

    <label>Event Image</label>
    <?php if(!empty($event['image'])): ?>
        <img src="<?= htmlspecialchars($event['image']) ?>" class="preview" id="previewImg">
    <?php else: ?>
        <p>No image uploaded.</p>
        <img class="preview" id="previewImg" style="display:none;">
    <?php endif; ?>
    <input type="file" name="image" accept="image/*" onchange="previewImage(event)">
    <input type="hidden" name="current_image" value="<?= htmlspecialchars($event['image']) ?>">

    <button type="submit" name="update">Update Event</button>
</form>
</div>

<script>
function previewImage(event){
    const preview = document.getElementById('previewImg');
    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = 'block';
}
</script>
</body>
</html>
