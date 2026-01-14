<?php
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);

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

$con = new mysqli("sql207.infinityfree.com","if0_39907436","nithish78","if0_39907436_nithish");
if($con->connect_error) die("Connection failed: ".$con->connect_error);

$student_email = $_SESSION['email'];

// Fetch student profile image
$profile_image = 'uploads/default.png'; // fallback
$stmt = $con->prepare("SELECT image FROM student WHERE email=? LIMIT 1");
$stmt->bind_param("s", $student_email);
$stmt->execute();
$stmt->bind_result($image);
if($stmt->fetch() && !empty($image) && file_exists('uploads/'.$image)){
    $profile_image = 'uploads/'.$image; // use uploaded image
}
$stmt->close();

// Mark all notifications as read
if(isset($_GET['mark_read'])){
    $con->query("UPDATE notifications SET is_read=1 WHERE student_email='$student_email'");
    header("Location: notification.php");
    exit();
}

// Fetch notifications
$result = $con->query("SELECT * FROM notifications WHERE student_email='$student_email' ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Notifications | Student Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; background:#0f111a; color:#e5e7eb; margin:0; padding:0; overflow-x:hidden; }
.sidebar { position:fixed; top:0; left:0; width:230px; height:100vh; background:#1f1f2e; display:flex; flex-direction:column; align-items:center; padding-top:30px; }
.sidebar img { width:100px; height:100px; border-radius:50%; margin-bottom:15px; object-fit:cover; border:2px solid #fff; }
.sidebar-link { width:100%; text-align:center; color:#f0f0f0; text-decoration:none; padding:12px 0; font-weight:600; margin-bottom:6px; }
.sidebar-link:hover { background:rgba(255,255,255,0.1); }

.container { margin-left:230px; padding:40px; }
h1 { font-size:26px; font-weight:700; margin-bottom:25px; }
.mark-read-btn { display:inline-block; background:#10b981; color:#fff; padding:8px 16px; border-radius:8px; text-decoration:none; font-weight:600; margin-bottom:25px; }
.mark-read-btn:hover { background:#059669; }

.notifications { display:flex; flex-direction:column; gap:15px; }
.notification-card { background:#1a1b2e; border-radius:12px; padding:18px 22px; box-shadow:0 5px 15px rgba(0,0,0,0.6); }
.notification-card.unread { border-left:4px solid #facc15; box-shadow:0 0 12px rgba(250,204,21,0.3); }
.notification-card h3 { margin:0 0 5px; color:#d946ef; font-size:17px; }
.notification-card p { margin:0; font-size:14px; color:#cbd5e1; }
.notification-date { margin-top:6px; font-size:12px; color:#9ca3af; text-align:right; }
</style>
</head>
<body>

<div class="sidebar">
  <!-- Profile image dynamically loaded -->
  <a href="profile.php">
    <img src="<?php echo htmlspecialchars($profile_image); ?>" alt="Profile Image">
  </a>
  <a href="student_dashboard.php" class="sidebar-link">Home</a>
  <a href="student_certificates.php" class="sidebar-link">Certificates</a>
  <a href="?filter=registered" class="sidebar-link">Registrations</a>
  <a href="notification.php" class="sidebar-link" style="background:rgba(255,255,255,0.1);">Notifications</a>
  <a href="logout.php" class="sidebar-link" style="background:rgba(239,68,68,0.8);border-radius:6px;">Logout</a>
</div>

<div class="container">
  <h1>Notifications 🔔</h1>
  <a href="?mark_read=1" class="mark-read-btn">Mark All as Read</a>
  <div class="notifications">
    <?php if($result && $result->num_rows>0): ?>
      <?php while($row = $result->fetch_assoc()): ?>
        <div class="notification-card <?php echo $row['is_read'] ? '' : 'unread'; ?>">
          <h3><?php echo htmlspecialchars($row['title']); ?></h3>
          <p><?php echo htmlspecialchars($row['message']); ?></p>
          <div class="notification-date"><?php echo htmlspecialchars($row['created_at']); ?></div>
        </div>
      <?php endwhile; ?>
    <?php else: ?>
      <p style="color:#9ca3af;">No notifications available.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>
