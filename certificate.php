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
// ✅ DB connection
$con = new mysqli("sql207.infinityfree.com", "if0_39907436", "nithish78", "if0_39907436_nithish");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// ✅ Generate certificate
if (isset($_GET['generate'])) {
    $student_name = urldecode($_GET['student']);
    $event_name = urldecode($_GET['event']);

    // ✅ Fetch registration info
    $stmt = $con->prepare("
        SELECT r.student_id, r.student_name, r.student_email, r.event_name, r.registration_date
        FROM registrations r 
        JOIN events e ON r.event_name = e.event_name 
        WHERE r.student_name = ? AND r.event_name = ? AND e.event_date <= NOW() 
        LIMIT 1
    ");
    $stmt->bind_param("ss", $student_name, $event_name);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) die("<p style='text-align:center;color:#ff5555;'>No completed registration found.</p>");

    $row = $result->fetch_assoc();

    // ✅ Generate image certificate
    $width = 800;
    $height = 600;
    $img = imagecreatetruecolor($width, $height);
    $white = imagecolorallocate($img, 255, 255, 255);
    $black = imagecolorallocate($img, 0, 0, 0);
    $blue = imagecolorallocate($img, 0, 255, 255);
    imagefilledrectangle($img, 0, 0, $width, $height, $white);

    imagestring($img, 5, 200, 50, "Certificate of Participation", $blue);
    imagestring($img, 4, 250, 150, "This is to certify that", $black);
    imagestring($img, 5, 250, 220, $row['student_name'], $black);
    imagestring($img, 4, 200, 300, "has successfully participated in", $black);
    imagestring($img, 5, 250, 370, $row['event_name'], $black);
    imagestring($img, 3, 600, 520, "Date: " . date('d-m-Y', strtotime($row['registration_date'])), $black);

    // ✅ Save file
    $dir = 'certificates/';
    if (!is_dir($dir)) mkdir($dir, 0777, true);

    $filename = $dir . $row['student_id'] . '_' . str_replace(' ', '_', $row['event_name']) . '.png';
    imagepng($img, $filename);
    imagedestroy($img);

    // ✅ Insert record into certificates table
    $stmt2 = $con->prepare("
        INSERT INTO certificates 
        (student_id, student_name, student_email, event_name, certificate_name, file_path, issue_date)
        VALUES (?, ?, ?, ?, 'Certificate', ?, NOW())
    ");
    $student_id = $row['student_id'];
    $student_email = $row['student_email'];
    $file_path = $filename;

    $stmt2->bind_param("issss", $student_id, $row['student_name'], $student_email, $row['event_name'], $file_path);
    $stmt2->execute();

    echo "<p style='text-align:center;color:#00ffff;'>✅ Certificate generated successfully: <a href='$filename' target='_blank'>Download</a></p>";
}

// ✅ Fetch completed registrations
$registrations = $con->query("
    SELECT r.student_name, r.event_name, r.registration_date 
    FROM registrations r 
    JOIN events e ON r.event_name = e.event_name 
    WHERE e.event_date <= NOW() 
    ORDER BY r.student_name ASC
");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Completed Registrations</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
body {
    font-family: 'Poppins', sans-serif;
    margin:0; padding:20px;
    background: linear-gradient(135deg,#0f2027,#203a43,#2c5364);
    color:#fff;
}
.table-container {
    background: rgba(26,31,46,0.85);
    backdrop-filter: blur(12px);
    border-radius:15px;
    max-width:900px;
    margin:40px auto;
    padding:25px;
    box-shadow:0 15px 35px rgba(0,0,0,0.5);
    overflow-x:auto;
}
h2 {
    text-align:center;
    color:#00ffff;
    font-size:28px;
    margin-bottom:25px;
}
table {
    width:100%;
    border-collapse:collapse;
}
th, td {
    padding:14px 12px;
    text-align:center;
    border-bottom:1px solid rgba(255,255,255,0.1);
}
th {
    background: linear-gradient(90deg,#00ffff,#0066ff);
    color:#1a1f2e;
    font-weight:600;
    text-transform:uppercase;
}
td {
    color:#ccc;
    font-size:14px;
}
tr:hover td { background: rgba(0,255,255,0.05); color:#fff; transition:0.3s; }
.generate-btn {
    padding:8px 14px;
    background: linear-gradient(90deg,#00ffff,#0066ff);
    border:none;
    border-radius:8px;
    font-weight:600;
    cursor:pointer;
    transition:0.3s;
}
.generate-btn:hover {
    background: linear-gradient(90deg,#0066ff,#00ffff);
    transform:scale(1.05);
    color:#fff;
}
@media screen and (max-width:768px){
    th,td{padding:12px 8px;font-size:13px;}
    .generate-btn{padding:6px 12px;font-size:14px;}
}
</style>
</head>
<body>
<div class="table-container">
<h2>Completed Registrations</h2>
<table>
<tr>
    <th>Student Name</th>
    <th>Event Name</th>
    <th>Registration Date</th>
    <th>Action</th>
</tr>
<?php while($row=$registrations->fetch_assoc()): ?>
<tr>
    <td><?php echo htmlspecialchars($row['student_name']); ?></td>
    <td><?php echo htmlspecialchars($row['event_name']); ?></td>
    <td><?php echo date('d-m-Y',strtotime($row['registration_date'])); ?></td>
    <td>
        <form method="get" style="margin:0;">
            <input type="hidden" name="student" value="<?php echo urlencode($row['student_name']); ?>">
            <input type="hidden" name="event" value="<?php echo urlencode($row['event_name']); ?>">
            <button type="submit" name="generate" class="generate-btn">Generate Certificate</button>
        </form>
    </td>
</tr>
<?php endwhile; ?>
</table>
</div>
</body>
</html>
