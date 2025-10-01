<?php
session_start();
include 'config.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email']; // Logged-in user's email
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Browse Thesis</title>
  <link rel="stylesheet" href="browse.css">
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
      <div class="main-title">Browse Thesis</div>

      <!-- Thesis Listings -->
      <div class="thesis-listings">
        <h3>All Thesis Submissions</h3>

        <ul class="thesis-list">
          <?php
          // Query all thesis submissions by other users
          $sql = "SELECT * FROM thesis WHERE email != '$email' ORDER BY upload_Date DESC";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
              echo "<li>";
              echo "<div class='thesis-title'>" . htmlspecialchars($row['title']) . "</div>";
              echo "<div class='thesis-info'>Uploaded by: " . htmlspecialchars($row['upload_by']) . "<br>Status: " . htmlspecialchars($row['status']) . "</div>";
              echo "<div class='thesis-actions'>
                      <a href='view_thesis.php?thesis_id=" . $row['thesis_id'] . "' target='_blank'>View</a>
                    </div>";
              echo "</li>";
          }
          } else {
              echo "<div class='no-theses'>No thesis available from other users.</div>";
          }
          ?>
        </ul>
      </div>
    </div>

  </div>
</body>
</html>
