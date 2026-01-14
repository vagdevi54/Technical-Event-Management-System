<?php
session_start();

// Check student login
if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'student') {
    die("You must be logged in to access this page. <a href='student_login.php'>Login</a>");
}

$student_email = $_SESSION['email'];

// Database connection
$servername = "sql207.infinityfree.com";
$username   = "if0_39907436";
$password   = "nithish78";
$database   = "if0_39907436_nithish";

$conn = new mysqli($servername, $username, $password, $database);
if ($conn->connect_error) die("Database connection failed: " . $conn->connect_error);

// Fetch all upcoming events
$events = [];
$sql = "SELECT event_name, event_date, description, image FROM events ORDER BY event_date ASC";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) $events[] = $row;
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>All Events</title>
<style>
body { 
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; 
    margin:0; 
    background:#0f111a; 
    color:#e5e7eb; 
}
.header { 
    text-align:center; 
    padding:20px; 
    background:#1c1f2e; 
    color:#22c55e; 
}
.header h1 { margin:0; font-size:28px; }

/* Grid container: 4 cards per row */
.container { 
    max-width:1200px; 
    margin:20px auto; 
    display:grid; 
    grid-template-columns: repeat(4, 1fr); /* 4 cards per row */
    gap:15px; 
    padding:0 15px; 
}

/* Event card */
.card { 
    background:#1c1f2e; 
    border-radius:10px; 
    overflow:hidden; 
    box-shadow:0 4px 12px rgba(0,0,0,0.5); 
    transition: transform 0.3s, box-shadow 0.3s; 
    display:flex;
    flex-direction:column;
    height:320px; /* uniform height */
}
.card:hover { 
    transform: translateY(-4px); 
    box-shadow:0 8px 18px rgba(0,0,0,0.6); 
}

/* Event image */
.card img { 
    width:100%; 
    height:150px; /* fixed image area */
    object-fit: contain; /* full image visible */
    background:#111; 
}

/* Card body */
.card-body { 
    padding:10px; 
    flex:1; /* fill remaining space */
    display:flex;
    flex-direction: column;
}
.card-body h2 { font-size:14px; margin:0 0 6px; color:#4f8ef7; }
.card-body .date { font-weight:bold; color:#22c55e; margin-bottom:6px; font-size:12px; }
.card-body p { margin:0; color:#ccc; font-size:12px; line-height:1.4; flex:1; }

/* Back link */
.back { display:inline-block; margin:10px 15px; color:#4f8ef7; text-decoration:none; font-weight:bold; }
.back:hover { text-decoration:underline; }

/* Responsive: 2 cards per row on smaller screens, 1 card on very small */
@media(max-width:1024px){ .container { grid-template-columns: repeat(2, 1fr); } }
@media(max-width:600px){ .container { grid-template-columns: 1fr; } }
@media(max-width:480px){ 
    .card-body h2 { font-size:13px; } 
    .card-body .date, .card-body p { font-size:11px; }
    .card { height:auto; }
}
</style>
</head>
<body>

<div class="header">
    <h1>All Events</h1>
</div>

<a class="back" href="student_dashboard.php">&larr; Back to Dashboard</a>

<div class="container">
<?php if (!empty($events)): ?>
    <?php foreach ($events as $event): ?>
        <div class="card">
            <img src="<?= !empty($event['image']) ? htmlspecialchars($event['image']) : 'default_event.png' ?>" alt="Event Image">
            <div class="card-body">
                <h2><?= htmlspecialchars($event['event_name']) ?></h2>
                <div class="date"><?= date('F j, Y', strtotime($event['event_date'])) ?></div>
                <p><?= htmlspecialchars($event['description']) ?></p>
            </div>
        </div>
    <?php endforeach; ?>
<?php else: ?>
    <p style="text-align:center; width:100%; margin-top:20px;">No events found.</p>
<?php endif; ?>
</div>

</body>
</html>
