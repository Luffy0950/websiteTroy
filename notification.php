<?php
session_start();
include 'config.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email']; // Logged-in user's email

// Handle panelist assignment
if (isset($_POST['assign_panelist'])) {
    $thesis_id = $_POST['thesis_id'];
    $panelist_id = $_POST['panelist_id'];

    // Insert into thesis_panelists table
    $sql = "INSERT INTO thesis_panelists (thesis_ID, panelist_id, date_assigned) VALUES (?, ?, NOW())";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ii", $thesis_id, $panelist_id);
    $stmt->execute();

    // Get panelist's name for the notification message
    $panelist_sql = "SELECT name FROM users WHERE id = ?";
    $panelist_stmt = $conn->prepare($panelist_sql);
    $panelist_stmt->bind_param("i", $panelist_id);
    $panelist_stmt->execute();
    $panelist_result = $panelist_stmt->get_result();
    $panelist = $panelist_result->fetch_assoc();
    $panelist_name = $panelist['name'];

    // Create a notification for the user
    $notification_message = "Your thesis has been assigned to panelist: " . $panelist_name;
    $notification_sql = "INSERT INTO notifications (email, message, is_read) VALUES (?, ?, 0)";
    $notification_stmt = $conn->prepare($notification_sql);
    $notification_stmt->bind_param("ss", $email, $notification_message);
    $notification_stmt->execute();

    // Redirect after assignment
    header("Location: user_page.php");
    exit();
}

// Fetch notifications for the logged-in user
$sql = "SELECT * FROM notifications WHERE email = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $email);
$stmt->execute();
$result = $stmt->get_result();

$notifications = [];
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}

// Mark notifications as read when clicked
if (isset($_GET['notification_id'])) {
    $notification_id = $_GET['notification_id'];
    $update_sql = "UPDATE notifications SET is_read = 1 WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $notification_id);
    $update_stmt->execute();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ThesisHub Notifications</title>
  <link rel="stylesheet" href="dashboard.css">
  <style>
    .notification-box {
        background-color: #f8f8f8;
        border: 1px solid #ccc;
        padding: 15px;
        margin: 10px 0;
        border-radius: 5px;
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1);
    }

    .notification-message {
        font-size: 16px;
        font-weight: bold;
        color: #333;
    }

    .notification-date {
        font-size: 12px;
        color: #888;
    }

    .notification-unread {
        background-color: #f1f1f1;
        border: 2px solid #ffcc00;
    }

    .no-notifications {
        text-align: center;
        font-size: 18px;
        color: #888;
    }
  </style>
</head>
<body>
  <div class="dashboard-wrapper">

    <!-- Sidebar -->
    <div class="dashboard-sidebar" id="sidebar">
      <h1>ThesisHub</h1>
      <ul class="sidebar-links">
        <li><a href="user_page.php">🏠 Dashboard</a></li>
        <li><a href="mythesis.php">📄 My Thesis</a></li>
        <li><a href="browse.php">📚 Browse Thesis</a></li>
        <li><a href="resources.php">🧰 Resources</a></li>
        <li><a href="user_settings.php">⚙ Settings</a></li>
        <li><a href="notification.php">🔔 Notifications</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
      </ul>
    </div>

    <!-- Main Content -->
    <div class="dashboard-main">
      <h2>Your Notifications</h2>

      <div class="notification-container">
        <?php if (count($notifications) > 0): ?>
          <?php foreach ($notifications as $notification): ?>
            <div class="notification-box <?php echo ($notification['is_read'] == 0) ? 'notification-unread' : ''; ?>">
              <p class="notification-message"><?php echo htmlspecialchars($notification['message']); ?></p>
              <p class="notification-date"><?php echo htmlspecialchars($notification['created_at']); ?></p>
              <?php if ($notification['is_read'] == 0): ?>
                <a href="notification.php?notification_id=<?php echo $notification['id']; ?>">Mark as Read</a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <p class="no-notifications">No notifications yet.</p>
        <?php endif; ?>
      </div>

    </div>
  </div>
</body>
</html>
