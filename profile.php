<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$role  = $_SESSION['role'] ?? 'student';

$con = new mysqli("sql207.infinityfree.com", "if0_39907436", "nithish78", "if0_39907436_nithish");
if ($con->connect_error) die("Connection failed: " . $con->connect_error);

$table = ($role === 'admin') ? 'admin' : 'student';

// Fetch user info
$userCheck = $con->query("SELECT * FROM `$table` WHERE email='$email'");
if ($userCheck->num_rows === 0) die("Error: Your record does not exist.");
$user = $userCheck->fetch_assoc();

// Determine profile image path
$image_path = (!empty($user['image']) && file_exists("uploads/".$user['image'])) 
                ? "uploads/".$user['image'] 
                : "avatar.png";

$message = "";

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    // Image upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $ext = pathinfo($_FILES['image']['name'], PATHINFO_EXTENSION);
        $allowed = ['jpg','jpeg','png','gif'];
        if (in_array(strtolower($ext), $allowed)) {
            $newFileName = $role."_".time()."_".rand(1000,9999).".".$ext;
            if (!is_dir("uploads")) mkdir("uploads", 0755, true);
            move_uploaded_file($_FILES['image']['tmp_name'], "uploads/".$newFileName);
            $con->query("UPDATE `$table` SET image='$newFileName' WHERE email='$email'");
            $message = "Profile image updated successfully!";
        } else {
            $message = "Invalid file type for image.";
        }
    }

    // Password update
    if (!empty($_POST['password'])) {
        $new_password = $_POST['password'];
        $confirm_password = $_POST['confirm_password'];
        if ($new_password !== $confirm_password) {
            $message = "Passwords do not match!";
        } else {
            $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
            $con->query("UPDATE `$table` SET password='$hashed_password' WHERE email='$email'");
            $message = "Password updated successfully!";
        }
    }

    // Reload updated user info and image
    $userCheck = $con->query("SELECT * FROM `$table` WHERE email='$email'");
    $user = $userCheck->fetch_assoc();
    $image_path = (!empty($user['image']) && file_exists("uploads/".$user['image'])) 
                    ? "uploads/".$user['image'] 
                    : "avatar.png";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Profile | Technical Event Management</title>
<style>
body { font-family: 'Poppins', sans-serif; margin:0; background: #f0f0f0; color: #333; }
.container { display: flex; min-height: 100vh; }
.sidebar { width: 250px; background: #111827; color: #fff; padding: 20px; display: flex; flex-direction: column; }
.sidebar-header { text-align: center; margin-bottom: 40px; }
.avatar { width: 90px; height: 90px; border-radius: 50%; border: 3px solid #3b82f6; margin-bottom: 10px; object-fit: cover; }
.user-name { font-size: 1.2em; font-weight: 600; }
.user-role { font-size: 0.9em; color: #9ca3af; }
.sidebar-nav ul { list-style: none; padding:0; }
.sidebar-nav li { margin: 15px 0; }
.sidebar-nav a { color: #d1d5db; text-decoration: none; padding: 8px 12px; display: block; border-radius: 6px; }
.sidebar-nav a:hover { background: #2563eb; color: #fff; }
.main-content { flex: 1; padding: 30px; }
.profile-header { text-align: center; margin-bottom: 30px; }
.profile-header h1 { font-size: 1.8em; color: #111827; }
.message { background: #d1fae5; color: #065f46; padding: 10px 15px; border-radius: 6px; margin-bottom: 20px; text-align: center; }
.profile-details { background: #fff; padding: 20px; border-radius: 8px; box-shadow: 0 2px 10px rgba(0,0,0,0.1); max-width: 500px; margin: 0 auto; }
.profile-details p { margin-bottom: 12px; font-size: 16px; }
form input[type="password"], form input[type="file"] { width: 100%; padding: 10px; margin-bottom: 10px; border: 1px solid #ccc; border-radius: 6px; font-family: inherit; }
form button { width: 100%; background: #2563eb; color: white; border: none; padding: 10px; border-radius: 6px; cursor: pointer; font-size: 16px; }
form button:hover { background: #1e40af; }
.edit-form { margin-top: 10px; }
button.edit-btn { background: #10b981; margin-bottom: 10px; width: 100%; padding: 10px; color: #fff; border:none; border-radius:6px; cursor:pointer; font-size: 16px; }
button.edit-btn:hover { background: #059669; }
@media (max-width: 900px) { .container { flex-direction: column; } .sidebar { width: 100%; } }
</style>
</head>
<body>

<div class="container">
  <aside class="sidebar">
    <div class="sidebar-header">
      <img class="avatar" src="<?php echo htmlspecialchars($image_path); ?>" alt="Profile Image" />
      <h2 class="user-name"><?php echo htmlspecialchars($user['email']); ?></h2>
      <p class="user-role"><?php echo ucfirst($role); ?></p>
    </div>
    <nav class="sidebar-nav">
      <ul>
        <li><a href="student_dashboard.php">Home</a></li>
        <li><a href="events.php">My Events</a></li>
        <li><a href="student_certificates.php">Certificates</a></li>
      </ul>
    </nav>
  </aside>

  <main class="main-content">
    <div class="profile-header">
      <h1>Profile Overview</h1>
    </div>

    <?php if($message !== "") echo "<div class='message'>$message</div>"; ?>

    <div class="profile-details">
      <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
      <p><strong>Role:</strong> <?php echo ucfirst($role); ?></p>

      <!-- Image Upload -->
      <form class="edit-form" method="POST" enctype="multipart/form-data">
        <label><strong>Change Profile Image:</strong></label>
        <input type="file" name="image" accept="image/*" required />
        <button type="submit">Update Image</button>
      </form>

      <!-- Password Update -->
      <form class="edit-form" method="POST">
        <label><strong>Change Password:</strong></label>
        <input type="password" name="password" placeholder="Enter new password" required />
        <input type="password" name="confirm_password" placeholder="Confirm new password" required />
        <button type="submit">Update Password</button>
      </form>
    </div>
  </main>
</div>

</body>
</html>
