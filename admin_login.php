<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Admin Login | Tech Event System</title>
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600&display=swap" rel="stylesheet">
<style>
* {
    margin:0;
    padding:0;
    box-sizing:border-box;
    font-family: 'Poppins', sans-serif;
}
body {
    height:100vh;
    background: linear-gradient(135deg, #0f172a, #1e293b, #0c4a6e, #0284c7);
    background-size: 400% 400%;
    animation: gradientShift 10s ease infinite;
    display:flex;
    justify-content:center;
    align-items:center;
}
@keyframes gradientShift {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}

/* Card */
.card {
    width:400px;
    max-width:90%;
    padding:40px 35px;
    border-radius:15px;
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(20px);
    box-shadow:0 10px 25px rgba(0,0,0,0.5);
    text-align:center;
    animation:fadeSlide 0.6s ease-out forwards;
}
@keyframes fadeSlide {
    0% {opacity:0; transform:translateY(30px);}
    100% {opacity:1; transform:translateY(0);}
}
.card h2 {
    font-size:28px;
    color:#0ea5e9;
    margin-bottom:25px;
    text-shadow:0 0 10px rgba(14,165,233,0.7);
}

/* Input Fields */
.input-group {
    position:relative;
    margin-bottom:20px;
}
.input-group input {
    width:100%;
    padding:12px 15px;
    border:none;
    border-radius:10px;
    font-size:15px;
    background: rgba(255,255,255,0.1);
    color:#fff;
    outline:none;
    transition: all 0.3s;
}
.input-group input:focus {
    background: rgba(255,255,255,0.2);
    box-shadow:0 0 10px #0ea5e9;
}

/* Button */
.btn {
    width:100%;
    padding:12px;
    margin-top:10px;
    border:none;
    border-radius:25px;
    font-size:16px;
    font-weight:600;
    cursor:pointer;
    color:#fff;
    background: linear-gradient(90deg,#0ea5e9,#22d3ee);
    box-shadow:0 5px 15px rgba(14,165,233,0.5);
    transition:0.3s;
}
.btn:hover {
    background: linear-gradient(90deg,#0284c7,#06b6d4);
    box-shadow:0 5px 20px rgba(14,165,233,0.7);
}

/* Links */
.link-line {
    margin-top:15px;
    font-size:14px;
    color:#cbd5e1;
}
.link-line a {
    color:#0ea5e9;
    text-decoration:none;
    font-weight:500;
}
.link-line a:hover { text-decoration:underline; }

/* Messages */
.message {
    padding:12px;
    border-radius:10px;
    margin-bottom:15px;
    font-weight:600;
}
.message.error { background: rgba(255,0,0,0.2); color:#ff6b6b; }
.message.success { background: rgba(0,255,100,0.2); color:#00ff9d; }

@media(max-width:480px){
    .card{ padding:30px 20px; }
}
</style>
</head>
<body>

<div class="card">
    <h2>Admin Login</h2>

    <?php
    if(isset($_SESSION['error']) || isset($_SESSION['success'])){
        echo '<div class="message '.(isset($_SESSION['error'])?'error':'success').'">';
        echo isset($_SESSION['error']) ? $_SESSION['error'] : $_SESSION['success'];
        echo '</div>';
        unset($_SESSION['error']);
        unset($_SESSION['success']);
    }
    ?>

    <form action="login.php" method="POST">
        <input type="hidden" name="role" value="admin">

        <div class="input-group">
            <input type="email" name="email" placeholder="Email" required>
        </div>

        <div class="input-group">
            <input type="password" name="password" placeholder="Password" required>
        </div>

        <button type="submit" class="btn">Login</button>
    </form>

   
</div>

</body>
</html>
