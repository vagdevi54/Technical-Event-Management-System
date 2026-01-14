<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Check student login
if (!isset($_SESSION['user_id']) && isset($_COOKIE['user_id'])) {
    $_SESSION['user_id']   = $_COOKIE['user_id'];
    $_SESSION['user_name'] = $_COOKIE['user_name'] ?? '';
    $_SESSION['role']      = $_COOKIE['role'] ?? '';
    $_SESSION['email']     = $_COOKIE['email'] ?? '';
    $_SESSION['loggedin']  = true;
}

if (!isset($_SESSION['loggedin']) || $_SESSION['role'] !== 'student') {
    header("Location: student_login.php");
    exit();
}

// Database connection
$con = new mysqli("sql207.infinityfree.com", "if0_39907436", "nithish78", "if0_39907436_nithish");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

// Get event name from URL
$event_name = $_GET['event_name'] ?? '';
if (empty($event_name)) {
    die("Invalid event selected.");
}

// Handle registration
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $student_id = trim($_POST['student_id'] ?? '');
    $student_name = trim($_POST['student_name'] ?? '');
    $student_email = trim($_POST['student_email'] ?? '');
    $event_name_post = trim($_POST['event_name'] ?? '');

    if (empty($student_id) || empty($student_name) || empty($student_email)) {
        $message = "⚠️ Please fill in all fields.";
    } else {
        // Check duplicate registration
        $check_stmt = $con->prepare("SELECT id FROM registrations WHERE student_id = ? AND event_name = ?");
        $check_stmt->bind_param("ss", $student_id, $event_name_post);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $message = "⚠️ You are already registered for this event.";
        } else {
            // Insert registration
            $stmt = $con->prepare("INSERT INTO registrations (student_id, student_name, student_email, event_name, registration_date) VALUES (?, ?, ?, ?, NOW())");
            $stmt->bind_param("ssss", $student_id, $student_name, $student_email, $event_name_post);

            if ($stmt->execute()) {
                echo "<script>
                        alert('✅ Successfully registered for $event_name_post!');
                        setTimeout(function(){
                            window.location.href = 'student_dashboard.php';
                        }, 1000);
                      </script>";
                exit;
            } else {
                $message = "❌ Error: Could not register. Please try again.";
            }

            $stmt->close();
        }

        $check_stmt->close();
    }
}

$con->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Event Registration</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
<style>
* {
    box-sizing: border-box;
    margin: 0;
    padding: 0;
    font-family: "Poppins", sans-serif;
}
body {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    /* ✅ Static modern gradient (no animation) */
    background: linear-gradient(135deg, #0f172a, #1e3a8a, #2563eb);
    background-attachment: fixed;
}
.container {
    background: rgba(255, 255, 255, 0.1);
    backdrop-filter: blur(20px);
    padding: 40px 35px;
    border-radius: 20px;
    width: 420px;
    color: #fff;
    box-shadow: 0 0 20px rgba(0,0,0,0.3);
    animation: fadeUp 0.6s ease-out;
}
@keyframes fadeUp {
    from {opacity: 0; transform: translateY(30px);}
    to {opacity: 1; transform: translateY(0);}
}
h2 {
    text-align: center;
    margin-bottom: 25px;
    font-size: 28px;
    color: #38bdf8;
    text-shadow: 0 0 8px rgba(56,189,248,0.7);
}
label {
    display: block;
    margin-bottom: 8px;
    color: #e0f2fe;
    font-weight: 600;
    font-size: 14px;
}
input[type="text"], input[type="email"] {
    width: 100%;
    padding: 12px 15px;
    margin-bottom: 20px;
    border: none;
    border-radius: 10px;
    background: rgba(255,255,255,0.15);
    color: #fff;
    font-size: 15px;
    transition: 0.3s;
}
input:focus {
    outline: none;
    background: rgba(255,255,255,0.25);
    box-shadow: 0 0 10px #38bdf8;
}
button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 25px;
    background: linear-gradient(90deg,#2563eb,#38bdf8);
    color: #fff;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}
button:hover {
    background: linear-gradient(90deg,#0ea5e9,#2563eb);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(56,189,248,0.5);
}
.message {
    background: rgba(255, 255, 255, 0.15);
    border-left: 4px solid #f87171;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 15px;
    text-align: center;
    font-weight: 500;
    color: #fca5a5;
}
a {
    display: block;
    text-align: center;
    margin-top: 15px;
    color: #93c5fd;
    text-decoration: none;
    font-weight: 500;
}
a:hover {
    text-decoration: underline;
}
@media (max-width: 480px) {
    .container {
        width: 90%;
        padding: 30px 25px;
    }
}
</style>
</head>
<body>
<div class="container">
    <h2>Event Registration</h2>

    <?php if (isset($message)) echo "<div class='message'>{$message}</div>"; ?>

    <form method="POST">
        <label>Event Name</label>
        <input type="text" name="event_name" value="<?php echo htmlspecialchars($event_name); ?>" readonly>

        <label>Student ID</label>
        <input type="text" name="student_id" placeholder="Enter your student ID" required>

        <label>Student Name</label>
        <input type="text" name="student_name" placeholder="Enter your full name" required>

        <label>Email</label>
        <input type="email" name="student_email" placeholder="Enter your email address" required>

        <button type="submit">Register Now</button>
    </form>

    <a href="student_dashboard.php">← Back to Home Page</a>
</div>
</body>
</html>
