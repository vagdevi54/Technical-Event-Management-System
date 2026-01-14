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
$student_name = explode('@', $student_email)[0];
$profile_image = 'avatar.png';

$stmt = $con->prepare("SELECT image FROM student WHERE email=? LIMIT 1");
$stmt->bind_param("s", $student_email);
$stmt->execute();
$stmt->bind_result($image);
if($stmt->fetch() && !empty($image) && file_exists('uploads/'.$image)){
    $profile_image = 'uploads/'.$image;
}
$stmt->close();

$filter = $_GET['filter'] ?? 'all';
$today = date("Y-m-d");

if($filter=='upcoming'){
    $eventsResult = $con->query("SELECT * FROM events WHERE event_date>='$today' ORDER BY event_date ASC");
} elseif($filter=='past'){
    $eventsResult = $con->query("SELECT * FROM events WHERE event_date<'$today' ORDER BY event_date DESC");
} elseif($filter=='registered'){
    $eventsResult = $con->query("SELECT e.*, r.student_name, r.registration_date 
        FROM events e INNER JOIN registrations r 
        ON e.event_name=r.event_name 
        WHERE r.student_email='$student_email' 
        ORDER BY e.event_date DESC");
} elseif($filter=='today'){
    $eventsResult = $con->query("SELECT * FROM events WHERE event_date='$today' ORDER BY event_date ASC");
} else {
    $eventsResult = $con->query("SELECT * FROM events ORDER BY event_date ASC");
}

$allEventsCount = $con->query("SELECT COUNT(*) as cnt FROM events")->fetch_assoc()['cnt'] ?? 0;
$todayEventsCount = $con->query("SELECT COUNT(*) as cnt FROM events WHERE event_date='$today'")->fetch_assoc()['cnt'] ?? 0;
$upcomingCount = $con->query("SELECT COUNT(*) as cnt FROM events WHERE event_date >= '$today'")->fetch_assoc()['cnt'] ?? 0;
$registeredCount = $con->query("SELECT COUNT(*) as cnt FROM registrations WHERE student_email='$student_email'")->fetch_assoc()['cnt'] ?? 0;
$completedCount = $con->query("SELECT COUNT(*) as cnt FROM events e INNER JOIN registrations r ON e.event_name=r.event_name WHERE r.student_email='$student_email' AND e.event_date<'$today'")->fetch_assoc()['cnt'] ?? 0;

$notifCount = $con->query("SELECT COUNT(*) as cnt FROM notifications WHERE student_email='$student_email' AND is_read=0")->fetch_assoc()['cnt'] ?? 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Student Dashboard</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
body { font-family:'Poppins',sans-serif; margin:0; padding:0; background:#0f111a; color:#e5e7eb; overflow-x:hidden; }
.sidebar { position:fixed; top:0; left:0; width:230px; height:100vh; background:#1f1f2e; padding-top:30px; display:flex; flex-direction:column; align-items:center; }
.sidebar img { width:100px; height:100px; border-radius:50%; margin-bottom:15px; object-fit:cover; }
.sidebar-link { width:100%; text-align:center; color:#f0f0f0; text-decoration:none; padding:12px 0; font-weight:600; margin-bottom:6px; position:relative; }
.sidebar-link:hover { background:rgba(255,255,255,0.1); }
.badge { background:#ef4444; color:white; font-size:12px; border-radius:50%; padding:2px 6px; position:absolute; top:5px; right:25px; }

.container { margin-left:230px; padding:40px; }
.welcome { font-size:26px; font-weight:700; margin-bottom:25px; }

.summary-cards { display:flex; gap:20px; flex-wrap:wrap; margin-bottom:35px; }
.summary-card { flex:1; min-width:160px; border-radius:18px; padding:25px; text-align:center; background:#3b3b5a; cursor:pointer; }
.summary-card:hover { transform:translateY(-4px); }

.cards { display:grid; grid-template-columns: repeat(4,1fr); gap:20px; }
.card { background:#1a1b2e; border-radius:15px; overflow:hidden; position:relative; display:flex; flex-direction:column; text-decoration:none; color:#fff; }
.card img { width:100%; height:150px; object-fit:contain; background:#111; }
.card-body { padding:15px; text-align:center; flex:1; display:flex; flex-direction:column; justify-content:space-between; }
.card-body h3 { font-size:15px; color:#d946ef; margin:5px 0; }
.card-body p { font-size:12px; color:#cbd5e1; margin:5px 0; }
.register-btn { display:inline-block; margin-top:6px; padding:6px 12px; font-size:12px; color:#fff; background:#8b5cf6; border-radius:6px; text-decoration:none; }
.register-btn:hover { background:#9333ea; }

.status-badge {
    position:absolute; top:8px; right:8px;
    padding:4px 8px; border-radius:6px;
    font-size:12px; font-weight:600; color:#fff;
}
.registered-badge {
    background:#22c55e;
    display:inline-block; margin-top:6px;
    padding:4px 8px; border-radius:6px;
    font-size:12px; font-weight:600; color:#fff;
}

/* ===== Modal (Pure CSS :target) ===== */
.modal {
  position:fixed; top:0; left:0; width:100%; height:100%;
  background:rgba(0,0,0,0.7); display:none; justify-content:center; align-items:center;
  z-index:999;
}
.modal:target { display:flex; }
.modal-content {
  background:#1e1e2e; padding:25px; border-radius:14px;
  width:90%; max-width:400px; text-align:center; color:#fff;
  position:relative; animation:pop .3s ease-out;
}
@keyframes pop { from{transform:scale(0.9);opacity:0;} to{transform:scale(1);opacity:1;} }
.modal-content img { width:100%; height:160px; object-fit:contain; border-radius:10px; margin-bottom:10px; }
.modal-content h2 { color:#a78bfa; margin:10px 0 5px; }
.modal-content p { font-size:14px; color:#d1d5db; }
.close-btn {
  position:absolute; top:10px; right:15px;
  background:#ef4444; color:#fff; padding:5px 10px;
  border-radius:6px; text-decoration:none; font-weight:600;
}
.close-btn:hover { background:#b91c1c; }
</style>
</head>
<body>

<div class="sidebar">
  <a href="profile.php"><img src="<?= htmlspecialchars($profile_image) ?>" alt="Profile"></a>
  <a href="student_dashboard.php" class="sidebar-link">Home</a>
  <a href="student_certificates.php" class="sidebar-link">Certificates</a>
  <a href="?filter=registered" class="sidebar-link">Registrations</a>
  <a href="notification.php" class="sidebar-link">🔔 Notifications <?php if($notifCount>0): ?><span class="badge"><?= $notifCount ?></span><?php endif; ?></a>
  <a href="logout.php" class="sidebar-link" style="background:rgba(239,68,68,0.8);border-radius:6px;">Logout</a>
</div>

<div class="container">
  <div class="welcome">Welcome Back, <?= htmlspecialchars($student_name) ?> 👋</div>

  <div class="summary-cards">
    <div class="summary-card" onclick="location.href='?filter=all'">All Events: <?= $allEventsCount ?></div>
    <div class="summary-card" onclick="location.href='?filter=today'">Today's Events: <?= $todayEventsCount ?></div>
    <div class="summary-card" onclick="location.href='?filter=upcoming'">Upcoming: <?= $upcomingCount ?></div>
    <div class="summary-card" onclick="location.href='?filter=registered'">Registered: <?= $registeredCount ?></div>
    <div class="summary-card" onclick="location.href='?filter=past'">Completed: <?= $completedCount ?></div>
  </div>

  <?php if($eventsResult && $eventsResult->num_rows>0): ?>
  <div class="cards">
    <?php while($event=$eventsResult->fetch_assoc()):
      $id = $event['id'];
      $status = ($event['event_date']==$today) ? "Today" : (($event['event_date']>$today) ? "Upcoming" : "Completed");
      $statusColor = ($status=="Today") ? "#22c55e" : (($status=="Upcoming") ? "#3b82f6" : "#ef4444");
      $already = $con->query("SELECT * FROM registrations WHERE student_email='$student_email' AND event_name='".$event['event_name']."'")->num_rows>0;
    ?>
    <!-- Card -->
    <a href="#event<?= $id ?>" class="card">
      <img src="<?= !empty($event['image'])?htmlspecialchars($event['image']):'default_event.png'; ?>">
      <div class="status-badge" style="background:<?= $statusColor ?>;"><?= $status ?></div>
      <div class="card-body">
        <h3><?= htmlspecialchars($event['event_name']) ?></h3>
        <div class="date"><?= htmlspecialchars($event['event_date']) ?></div>
        <p><?= htmlspecialchars($event['description']) ?></p>
        <?php if($already): ?>
          <div class="registered-badge">Registered</div>
        <?php else: ?>
          <div class="register-btn">View</div>
        <?php endif; ?>
      </div>
    </a>

    <!-- Modal -->
    <div id="event<?= $id ?>" class="modal">
      <div class="modal-content">
        <a href="#" class="close-btn">Cancel ✖</a>
        <img src="<?= !empty($event['image'])?htmlspecialchars($event['image']):'default_event.png'; ?>">
        <h2><?= htmlspecialchars($event['event_name']) ?></h2>
        <p>📅 <?= htmlspecialchars($event['event_date']) ?></p>
        <p><?= htmlspecialchars($event['description']) ?></p>
        <?php if(!$already): ?>
          <a href="register_event.php?event_name=<?= urlencode($event['event_name']) ?>" class="register-btn">Register</a>
        <?php else: ?>
          <div class="registered-badge">Already Registered</div>
        <?php endif; ?>
      </div>
    </div>
    <?php endwhile; ?>
  </div>
  <?php else: ?>
    <p style="text-align:center;font-size:16px;color:#9ca3af;">No events available.</p>
  <?php endif; ?>
</div>
</body>
</html>
