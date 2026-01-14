<?php
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);

// ✅ Check login
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])) {
    $_SESSION['user_id']   = $_COOKIE['user_id'];
    $_SESSION['user_name'] = $_COOKIE['user_name'] ?? '';
    $_SESSION['role']      = $_COOKIE['role'] ?? '';
    $_SESSION['email']     = $_COOKIE['email'] ?? '';
    $_SESSION['loggedin']  = true;
}
if(!isset($_SESSION['loggedin']) || $_SESSION['role']!=='student'){
    header("Location: student_login.php");
    exit();
}

// ✅ DB connection
$con = new mysqli("sql207.infinityfree.com","if0_39907436","nithish78","if0_39907436_nithish");
if($con->connect_error) die("Connection failed: ".$con->connect_error);

// ✅ Get current student ID from session
$student_id = $_SESSION['student_id'] ?? 0;

// ✅ Fetch certificates for this student
$stmt = $con->prepare("
    SELECT event_name, certificate_name, file_path, issue_date 
    FROM certificates 
    WHERE student_id = ?
    ORDER BY issue_date DESC
");
$stmt->bind_param("i", $student_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>My Certificates</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
body { font-family: 'Poppins', sans-serif; background: linear-gradient(135deg,#0f2027,#203a43,#2c5364); color:#fff; margin:0; padding:20px; }
.container { max-width:900px; margin:auto; background:rgba(26,31,46,0.85); border-radius:15px; padding:25px; box-shadow:0 15px 35px rgba(0,0,0,0.5); }
h2 { text-align:center; color:#00ffff; margin-bottom:20px; }
table { width:100%; border-collapse:collapse; }
th,td { padding:12px; text-align:center; border-bottom:1px solid rgba(255,255,255,0.1); }
th { background: linear-gradient(90deg,#00ffff,#0066ff); color:#1a1f2e; }
tr:hover td { background:rgba(0,255,255,0.05); }
a { color:#00ffff; text-decoration:none; }
a:hover { text-decoration:underline; }
p.no-cert { text-align:center; color:#ff6666; margin-top:30px; }
</style>
</head>
<body>
<div class="container">
<h2>My Certificates</h2>

<?php if($result->num_rows > 0): ?>
<table>
<tr>
  <th>Event Name</th>
  <th>Certificate</th>
  <th>Issue Date</th>
  <th>Download</th>
</tr>
<?php while($row = $result->fetch_assoc()): ?>
<tr>
  <td><?php echo htmlspecialchars($row['event_name']); ?></td>
  <td><?php echo htmlspecialchars($row['certificate_name']); ?></td>
  <td><?php echo date('d-m-Y', strtotime($row['issue_date'])); ?></td>
  <td><a href="<?php echo htmlspecialchars($row['file_path']); ?>" target="_blank">View / Download</a></td>
</tr>
<?php endwhile; ?>
</table>
<?php else: ?>
<p class="no-cert">No certificates available yet.</p>
<?php endif; ?>

</div>
</body>
</html>
