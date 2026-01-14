<?php
session_start();
ini_set('display_errors',1);
error_reporting(E_ALL);

// ✅ Admin check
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

// ✅ Database connection
$con = new mysqli("sql207.infinityfree.com", "if0_39907436", "nithish78", "if0_39907436_nithish");
if($con->connect_error){
    die("Database connection failed: " . $con->connect_error);
}

// ✅ Handle delete action
if(isset($_GET['delete'])){
    $del_id = intval($_GET['delete']);
    $stmt = $con->prepare("DELETE FROM registrations WHERE id = ?");
    $stmt->bind_param("i", $del_id);
    $stmt->execute();
    $stmt->close();
    $msg = "✅ Registration deleted successfully.";
}

// ✅ Handle search
$search = '';
$where = '';
if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $search = trim($_GET['search']);
    $search_esc = $con->real_escape_string($search);
    $where = "WHERE id LIKE '%$search_esc%' 
        OR student_id LIKE '%$search_esc%' 
        OR student_name LIKE '%$search_esc%' 
        OR student_email LIKE '%$search_esc%' 
        OR event_name LIKE '%$search_esc%'";
}

// ✅ Fetch registered users
$usersResult = $con->query("SELECT * FROM registrations $where ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Manage Registered Users</title>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
<style>
/* === Body === */
body {
    font-family: 'Poppins', sans-serif;
    background: #111827;
    margin: 0;
    padding: 30px;
    color: #fff;
}

/* === Headline === */
h2 {
    text-align: center;
    color: #00bcd4;
    margin-bottom: 20px;
    font-size: 28px;
}

/* === Success message === */
.msg {
    max-width: 1000px;
    margin: 0 auto 20px;
    padding: 12px;
    background: #1f2937;
    border-left: 5px solid #00bcd4;
    font-weight: 600;
    border-radius: 6px;
    text-align: center;
    color: #00bcd4;
}

/* === Centered Search Bar === */
.search-form {
    max-width: 1000px;
    margin: 20px auto;
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
}

.search-form input[type="text"] {
    flex: 1;
    min-width: 250px;
    padding: 12px 16px;
    border-radius: 8px;
    border: 1px solid #555;
    background: #1f2937;
    color: #fff;
    font-size: 16px;
    font-weight: 500;
}

.search-form button {
    padding: 12px 20px;
    border-radius: 8px;
    border: none;
    background: #00bcd4;
    color: #111827;
    font-size: 16px;
    font-weight: 600;
    cursor: pointer;
}

.search-form button:hover {
    background: #0097a7;
    color: #fff;
}

/* === Table === */
.table-container {
    max-width: 1000px;
    margin: 20px auto;
    background: #1f2937;
    border-radius: 10px;
    overflow-x: auto;
    padding: 20px;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 700px;
}

th, td {
    padding: 14px;
    text-align: left;
    border-bottom: 1px solid #333;
}

th {
    background: #374151;
    color: #00bcd4;
    position: sticky;
    top: 0;
    z-index: 2;
}

tbody tr:nth-child(even) { background: #111827; }
tbody tr:nth-child(odd)  { background: #1a202c; }
tbody tr:hover { background: #374151; }

td, th { color: #fff; }

/* === Delete Button === */
.delete-btn {
    background: #f44336;
    color: #fff;
    padding: 6px 14px;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-weight: 500;
}

.delete-btn:hover { 
    background: #d32f2f; 
}

/* === Responsive === */
@media(max-width: 768px){
    table, th, td { font-size: 14px; }
    h2 { font-size: 24px; }
    .search-form input[type="text"] { width: 100%; }
}
</style>
</head>
<body>

<h2>👥 Manage Registered Users</h2>

<?php if(!empty($msg)) echo "<div class='msg'>" . htmlspecialchars($msg) . "</div>"; ?>

<form class="search-form" method="get">
    <input type="text" name="search" value="<?= htmlspecialchars($search) ?>" placeholder="Search by ID, Name, Email, or Event">
    <button type="submit">Search</button>
</form>

<div class="table-container">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Student ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Event Name</th>
                <th>Registration Date</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
        <?php if($usersResult && $usersResult->num_rows > 0): ?>
            <?php while($row = $usersResult->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['id']) ?></td>
                    <td><?= htmlspecialchars($row['student_id']) ?></td>
                    <td><?= htmlspecialchars($row['student_name']) ?></td>
                    <td><?= htmlspecialchars($row['student_email']) ?></td>
                    <td><?= htmlspecialchars($row['event_name']) ?></td>
                    <td><?= htmlspecialchars($row['registration_date']) ?></td>
                    <td>
                        <a href="?delete=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this registration?')">Delete</a>
                    </td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr>
                <td colspan="7" style="text-align:center;">No registered users found.</td>
            </tr>
        <?php endif; ?>
        </tbody>
    </table>
</div>

</body>
</html>
