<?php
session_start();
$error = isset($_SESSION['error']) ? $_SESSION['error'] : '';
unset($_SESSION['error']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Student Login | Tech Event System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* { margin:0; padding:0; box-sizing:border-box; }

body {
    font-family: 'Poppins', sans-serif;
    height:100vh;
    display:flex;
    justify-content:center;
    align-items:center;
    background: linear-gradient(135deg, #0f172a, #1e293b, #0c4a6e, #0284c7);
    background-size: 400% 400%;
    animation: gradientFlow 10s ease infinite;
    color:#fff;
}

/* Background gradient animation */
@keyframes gradientFlow {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Login Card */
.login-container {
    background: rgba(255,255,255,0.05);
    backdrop-filter: blur(15px);
    border-radius: 12px;
    width: 380px;
    padding: 40px 35px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.5);
    text-align: center;
    animation: slideFadeIn 0.8s ease-out forwards;
    transform: translateY(50px);
}
@keyframes slideFadeIn {
    0% { opacity:0; transform:translateY(50px); }
    100% { opacity:1; transform:translateY(0); }
}

.login-container h2 {
    margin-bottom:30px;
    font-size:26px;
    font-weight:600;
    color:#0ea5e9;
    text-shadow: 0 0 8px rgba(14,165,233,0.7);
}

.input-group {
    position: relative;
    margin-bottom: 25px;
}

.input-group input {
    width:100%;
    padding:12px 15px 12px 40px;
    border:1px solid #334155;
    border-radius:8px;
    background: rgba(255,255,255,0.1);
    color:#fff;
    font-size:15px;
    outline:none;
    transition: all 0.3s;
}
.input-group input::placeholder { color:#cbd5e1; }
.input-group input:focus {
    border-color:#0ea5e9;
    box-shadow:0 0 8px rgba(14,165,233,0.5);
}

.input-group svg {
    position:absolute;
    top:50%;
    left:12px;
    transform:translateY(-50%);
    width:18px; height:18px;
    stroke:#cbd5e1;
    stroke-width:2;
}

/* Button */
.btn {
    width:100%;
    padding:12px;
    background: linear-gradient(90deg,#0ea5e9,#22d3ee);
    border:none;
    border-radius:8px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    color:#fff;
    transition: all 0.3s;
}
.btn:hover { background: linear-gradient(90deg,#0284c7,#06b6d4); }

/* Links and messages */
.register-link {
    display:block;
    text-align:center;
    margin-top:20px;
    font-size:14px;
    color:#cbd5e1;
    text-decoration:none;
}
.register-link:hover { color:#0ea5e9; }

.error-msg {
    margin-bottom:15px;
    color:#f87171;
    font-weight:500;
}
</style>
</head>
<body>

<div class="login-container">
    <h2>Student Login</h2>

    <?php if ($error): ?>
        <div class="error-msg"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>

    <form action="login.php" method="POST" autocomplete="off">
        <input type="hidden" name="role" value="student">
        
        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="10"/>
                <path d="M16 12H8"/>
            </svg>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
            <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path d="M12 11c0-3.866-3.134-7-7-7s-7 3.134-7 7 3.134 7 7 7 7-3.134 7-7z"/>
                <path d="M2 12h20"/>
            </svg>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

    <a href="student_reg.php" class="register-link">
        Don’t have an account? <strong>Register</strong>
    </a>
</div>

</body>
</html>
