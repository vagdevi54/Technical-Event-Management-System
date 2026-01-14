<?php
// Sample event details array based on event type (query parameter)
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
$events = [
    'ai-hackathon' => [
        'title' => 'AI Hackathon 2025',
        'date' => 'Oct 15–16, 2025',
        'location' => 'Online',
        'description' => 'Join us for an exciting AI Hackathon where developers compete to build cutting-edge AI solutions. Plenty of prizes and networking opportunities!',
        'image' => 'https://images.unsplash.com/photo-1581091870621-9be326ae62d2'
    ],
    'cloud-workshop' => [
        'title' => 'Cloud Computing Workshop',
        'date' => 'Nov 2, 2025',
        'location' => 'Tech Campus Auditorium',
        'description' => 'Learn the basics of cloud computing and get hands-on experience in a collaborative workshop setting.',
        'image' => 'https://images.unsplash.com/photo-1584697964192-2a5ff8831b02'
    ],
    'cybersecurity-webinar' => [
        'title' => 'Cybersecurity Webinar',
        'date' => 'Nov 10, 2025',
        'location' => 'Zoom',
        'description' => 'This webinar will cover the latest trends and techniques in cybersecurity to help you protect your online presence.',
        'image' => 'https://images.unsplash.com/photo-1581093448793-4d25cb105b18'
    ],
    'mobile-dev' => [
        'title' => 'Mobile App Development',
        'date' => 'Dec 5–6, 2025',
        'location' => 'Tech Campus Auditorium',
        'description' => 'A two-day workshop on mobile app development, covering everything from design to deployment.',
        'image' => 'https://images.unsplash.com/photo-1531497865147-87fca6bc72b1'
    ],
    'data-science-bootcamp' => [
        'title' => 'Data Science Bootcamp',
        'date' => 'Feb 20–22, 2025',
        'location' => 'Online',
        'description' => 'A bootcamp designed for aspiring data scientists, offering hands-on experience in Python, machine learning, and data analysis.',
        'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c'
    ]
];

// Get the event from the URL parameter
$event = isset($_GET['event']) ? $_GET['event'] : 'ai-hackathon'; // Default to AI Hackathon if no event is selected

// Fetch the event details from the array
$eventDetails = isset($events[$event]) ? $events[$event] : null;

if (!$eventDetails) {
    echo "Event not found.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title><?php echo $eventDetails['title']; ?> - TechEventHub</title>
  <style>
    body { font-family: Arial, sans-serif; margin: 0; padding: 0; background: #f9f9f9; color: #333; }
    header { background: #2c3e50; color: white; text-align: center; padding: 20px; }
    .container { max-width: 900px; margin: 40px auto; padding: 20px; background: white; border-radius: 8px; box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1); }
    .event-title { font-size: 2rem; margin-bottom: 20px; color: #2c3e50; }
    .event-date, .event-location { font-size: 1.1rem; margin-bottom: 10px; }
    .event-description { font-size: 1rem; margin-bottom: 20px; }
    img { max-width: 100%; height: auto; border-radius: 8px; }
  </style>
</head>
<body>

  <header>
    <h1>TechEventHub</h1>
    <p>Event Details</p>
  </header>

  <div class="container">
    <h2 class="event-title"><?php echo $eventDetails['title']; ?></h2>
    <img src="<?php echo $eventDetails['image']; ?>" alt="<?php echo $eventDetails['title']; ?>">
    <p class="event-date">Date: <?php echo $eventDetails['date']; ?></p>
    <p class="event-location">Location: <?php echo $eventDetails['location']; ?></p>
    <p class="event-description"><?php echo $eventDetails['description']; ?></p>
    <a href="events.html">Back to Events</a>
  </div>

</body>
</html>
