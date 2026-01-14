<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// ✅ Admin login check
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'admin') {
    header("Location: admin_login.php");
    exit();
}

// ✅ Database connection
$con = new mysqli("sql207.infinityfree.com", "if0_39907436", "nithish78", "if0_39907436_nithish");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// ✅ Fetch admin profile safely
$admin_email = $_SESSION['email'] ?? '';
$admin = [];

if (!empty($admin_email)) {
    $stmt = $con->prepare("SELECT * FROM admin WHERE email = ?");
    $stmt->bind_param("s", $admin_email);
    $stmt->execute();
    $result = $stmt->get_result();
    $admin = $result->fetch_assoc();
    $stmt->close();
}

$admin_name = $admin['name'] ?? 'Admin';
$profile_image = (!empty($admin['image']) && file_exists("uploads/" . $admin['image']))
    ? "uploads/" . $admin['image']
    : "avatar.png";

// ✅ Stats
$totalEvents = $con->query("SELECT COUNT(*) as cnt FROM events")->fetch_assoc()['cnt'] ?? 0;
$totalUsers  = $con->query("SELECT COUNT(*) as cnt FROM student")->fetch_assoc()['cnt'] ?? 0;
$upcomingEvents = $con->query("SELECT COUNT(*) as cnt FROM events WHERE event_date >= CURDATE()")->fetch_assoc()['cnt'] ?? 0;

// ✅ Fetch all events
$eventsResult = $con->query("SELECT * FROM events ORDER BY event_date ASC");

function esc($s) { return htmlspecialchars($s, ENT_QUOTES, 'UTF-8'); }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
<style>
:root {
  --bg-dark:#0f111a; --text-light:#e5e7eb; --sidebar-bg:#1c1f2e;
  --btn-create:#22c55e; --btn-edit:#3b82f6; --btn-delete:#ef4444; --btn-cert:#facc15;
}
body {
  margin:0; font-family:'Poppins',sans-serif;
  background:var(--bg-dark); color:var(--text-light);
}
.sidebar {
  position:fixed; top:0; left:0;
  width:260px; height:100vh;
  background:var(--sidebar-bg);
  padding:40px 25px;
  display:flex; flex-direction:column;
}
.sidebar .profile-block {
  text-align:center; margin-bottom:25px;
  padding:12px; border-radius:12px;
  cursor:pointer;
}
.sidebar .profile-block img {
  width:90px; height:90px;
  border-radius:50%;
  border:2px solid #fff;
  margin-bottom:10px; object-fit:cover;
}
.sidebar .profile-block h3 { margin:5px 0 3px; font-size:18px; }
.sidebar a {
  display:block; color:#fff; text-decoration:none;
  padding:12px 14px; border-radius:10px; margin-bottom:10px;
  font-weight:500; transition:0.3s;
}
.sidebar a:hover { background:rgba(255,255,255,0.1); }

.main { margin-left:280px; padding:40px 50px; }
.header h1 { font-size:28px; font-weight:700; margin:0; }
.stats { display:flex; gap:24px; margin-top:25px; flex-wrap:wrap; }
.stat {
  flex:0 0 220px; background:linear-gradient(135deg,#8b5cf6,#ec4899);
  border-radius:14px; padding:24px; text-align:center;
  box-shadow:0 6px 20px rgba(0,0,0,0.4);
}
.stat h3 { margin:0; font-size:16px; }
.stat .num { font-size:32px; font-weight:700; margin-top:10px; }

.add-btn {
  display:inline-block; background:var(--btn-create);
  color:#fff; padding:12px 20px; border-radius:10px;
  text-decoration:none; font-weight:600; margin-top:25px;
}
.add-btn:hover { background:#16a34a; }

.cards-container {
  display:flex; flex-wrap:wrap; gap:16px; margin-top:35px;
}
.card {
  flex:0 0 23%; background:#1a1b2e; border-radius:14px;
  box-shadow:0 4px 12px rgba(0,0,0,0.3);
  overflow:hidden; transition:0.3s; display:flex;
  flex-direction:column;
}
.card:hover { transform:translateY(-5px); box-shadow:0 8px 20px rgba(0,0,0,0.4); }
.card img { width:100%; height:120px; object-fit:contain; background:#111; display:block; }
.card-body { padding:10px; }
.card-body h2 { font-size:16px; margin:0 0 4px; color:#fff; }
.card-body .date { font-size:12px; color:#d946ef; font-weight:600; margin-bottom:6px; }
.card-body p { font-size:12px; color:#9ca3af; margin-bottom:6px; }
.card-actions { margin-top:8px; display:flex; gap:6px; flex-wrap:wrap; justify-content:center; }
.btn { padding:4px 10px; border-radius:6px; text-decoration:none; font-size:12px; font-weight:600; color:#fff; }
.btn-edit { background:var(--btn-edit); }
.btn-delete { background:var(--btn-delete); }
.btn-cert { background:var(--btn-cert); color:#000; }

.modal {
  position:fixed; top:0; left:0;
  width:100%; height:100%;
  background:rgba(0,0,0,0.7);
  display:none; align-items:center; justify-content:center;
  z-index:999;
}
.modal:target { display:flex; }
.modal-content {
  background:#1e1e2e; padding:25px; border-radius:14px;
  width:90%; max-width:420px; text-align:center; color:#fff;
  position:relative; animation:pop 0.3s ease-out;
}
@keyframes pop { from {transform:scale(0.9);opacity:0;} to {transform:scale(1);opacity:1;} }
.modal-content img { width:100%; height:160px; object-fit:contain; border-radius:10px; margin-bottom:10px; }
.modal-content h2 { color:#a78bfa; margin:10px 0 5px; }
.modal-content p { font-size:14px; color:#d1d5db; }
.modal-actions { margin-top:12px; display:flex; justify-content:center; gap:8px; flex-wrap:wrap; }
.close-btn {
  display:inline-block; background:#ef4444; color:#fff;
  padding:6px 14px; border-radius:6px; text-decoration:none;
  font-weight:600; margin-top:12px;
}
.close-btn:hover { background:#b91c1c; }
</style>
</head>
<body>

<!-- Sidebar -->
<div class="sidebar">
  <a href="profile.php" class="profile-block">
    <img src="<?= esc($profile_image) ?>" alt="Admin">
    <h3><?= esc($admin_name) ?></h3>
  </a>
  <a href="create_events.php">Create Event</a>
  <a href="manage_user.php">Manage Users</a>
  <a href="certificate.php">Certificates</a>
  <a href="logout.php">Logout</a>
</div>

<!-- Main -->
<div class="main">
  <div class="header"><h1>Welcome, <?= esc($admin_name) ?>!</h1></div>

  <div class="stats">
    <div class="stat"><h3>Total Events</h3><div class="num"><?= $totalEvents ?></div></div>
    <div class="stat"><h3>Total Users</h3><div class="num"><?= $totalUsers ?></div></div>
    <div class="stat"><h3>Upcoming Events</h3><div class="num"><?= $upcomingEvents ?></div></div>
  </div>

  <a href="create_events.php" class="add-btn">+ Create New Event</a>

  <div class="cards-container">
    <?php
    if ($eventsResult && $eventsResult->num_rows > 0) {
        while ($event = $eventsResult->fetch_assoc()) {
            $id = (int)$event['id'];
            $name = esc($event['event_name']);
            $date = esc($event['event_date']);
            $desc = esc($event['description']);
            $img = !empty($event['image']) ? esc($event['image']) : 'default_event.png';

            echo "
            <a href='#modal$id' class='card'>
              <img src='$img'>
              <div class='card-body'>
                <h2>$name</h2>
                <div class='date'>$date</div>
                <p>$desc</p>
                <div class='card-actions'>
                  <span class='btn btn-edit'>View</span>
                </div>
              </div>
            </a>

            <div id='modal$id' class='modal'>
              <div class='modal-content'>
                <h2>$name</h2>
                <img src='$img' alt='Event Image'>
                <p>📅 $date</p>
                <p>$desc</p>
                <div class='modal-actions'>
                  <a href='edit_event.php?id=$id' class='btn btn-edit'>Edit</a>
                  <a href='delete_event.php?id=$id' class='btn btn-delete' onclick=\"return confirm('Delete this event?');\">Delete</a>
                  <a href='certificate.php?event_id=$id' class='btn btn-cert'>Certificate</a>
                </div>
                <a href='#' class='close-btn'>Cancel</a>
              </div>
            </div>";
        }
    } else {
        echo "<p style='text-align:center;color:#9ca3af;'>No events found.</p>";
    }
    ?>
  </div>
</div>
</body>
</html>
