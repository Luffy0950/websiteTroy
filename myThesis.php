<?php
session_start();
include 'config.php'; // Connection to the database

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
  <title>My Thesis - ThesisHub</title>
  <link rel="stylesheet" href="dashboard.css">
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
      <!-- Profile Icon -->
      <div class="profile-icon">
        <a href="profile.php">
          <img src="dog.jpg" alt="Profile" class="profile-pic">
        </a>
      </div>

      <div class="main-title">My Thesis</div>

      <!-- Manage Thesis Section -->
      <div class="thesis-management">
        <h3>My Uploaded Thesis</h3>

        <table border="1" cellpadding="10" cellspacing="0">
          <thead>
            <tr>
              <th>Title</th>
              <th>Status</th>
              <th>Date Submitted</th>
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
          // Query to fetch the user's uploaded thesis
          $sql = "SELECT * FROM thesis WHERE email='$email' ORDER BY upload_Date DESC";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($row['title']) . "</td>";
              echo "<td>" . htmlspecialchars($row['status']) . "</td>";
              echo "<td>" . htmlspecialchars($row['upload_Date']) . "</td>";
              echo "<td>
                  <a href='view_thesis.php?file=" . urlencode(basename($row['file_path'])) . "' target='_blank'>View</a>
                    <a href='edit_thesis.php?id=" . $row['thesis_id'] . "'>Edit</a> |
                    <a href='delete_thesis.php?id=" . $row['thesis_id'] . "' onclick=\"return confirm('Are you sure you want to delete this?')\">Delete</a>
                    </td>";
              echo "</tr>";
            }
          } else {
              echo "<tr><td colspan='4'>No thesis uploaded yet.</td></tr>";
          }
          ?>
          </tbody>
        </table>

        <br>
        <a href="upload_Thesis.php" class="panel-button">Submit New Thesis</a>
      </div>

    </div>

  </div>
</body>
</html>
