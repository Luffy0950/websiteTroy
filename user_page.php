<?php
session_start();
include 'config.php'; // Connection sa database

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
  <title>ThesisHub Dashboard</title>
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

      <div class="main-title">Dashboard Overview</div>

      <!-- Manage Thesis Section -->
      <div class="thesis-management">
        <h3>Manage My Thesis</h3>

        <table border="1" cellpadding="10" cellspacing="0">
          <thead>
            <tr>
              <th>Title</th>
              <th>Status</th>
              <th>Date Submitted</th>
              <th>Remarks</th>
              <th>Assigned Panelist</th>
              <th>English Critic</th> 
              <th>Actions</th>
            </tr>
          </thead>
          <tbody>
          <?php
          // Query sa thesis nga gi-upload sa user with critic info
          $sql = "
              SELECT t.thesis_id, t.title, t.status, t.upload_Date, t.remarks,
                     tp.panelist_id, u.name AS panelist_name,
                     c.name AS critic_name
              FROM thesis t
              LEFT JOIN thesis_panelists tp ON t.thesis_id = tp.thesis_ID
              LEFT JOIN users u ON tp.panelist_id = u.id
              LEFT JOIN users c ON t.critic_email = c.email
              WHERE t.email='$email'
              ORDER BY t.upload_Date DESC
          ";
          $result = $conn->query($sql);

          if ($result->num_rows > 0) {
            while($row = $result->fetch_assoc()) {
              echo "<tr>";
              echo "<td>" . htmlspecialchars($row['title']) . "</td>";
              echo "<td>" . htmlspecialchars($row['status']) . "</td>";
              echo "<td>" . htmlspecialchars($row['upload_Date']) . "</td>";
              echo "<td>" . (!empty($row['remarks']) ? htmlspecialchars($row['remarks']) : 'No remarks yet') . "</td>";
              echo "<td>" . (!empty($row['panelist_name']) ? htmlspecialchars($row['panelist_name']) : 'No panelist assigned') . "</td>";
              echo "<td>" . (!empty($row['critic_name']) ? htmlspecialchars($row['critic_name']) : 'No English Critic assigned') . "</td>";
              echo "<td>
                      <a href='view_thesis.php?thesis_id=" . (isset($row['thesis_id']) ? $row['thesis_id'] : '') . "' target='_blank'>View</a> |
                      <a href='delete_thesis.php?id=" . (isset($row['thesis_id']) ? $row['thesis_id'] : '') . "' onclick=\"return confirm('Are you sure you want to delete this?')\">Delete</a>
                    </td>";
              echo "</tr>";
            }
          } else {
              echo "<tr><td colspan='7'>No thesis uploaded yet.</td></tr>";
          }
          ?>
          </tbody>
        </table>

        <br>
        <a href="upload_Thesis.php" class="panel-button">Submit New Thesis</a>
      </div>

      <!-- Activity + Calendar -->
      <div class="activity-calendar-container">

        <!-- Activity Section -->
        <div class="activity-section">
          <h3>Recent Activity</h3>
          <ul>
            <li>Updated thesis title</li>
            <li>Uploaded documents</li>
          Received feedback</li>
            <li>Meeting with adviser</li>
          </ul>
        </div>

        <!-- Calendar Section -->
        <div class="calendar-section">
          <h3>Calendar</h3>
          <table class="calendar">
            <thead>
              <tr>
                <th>Sun</th>
                <th>Mon</th>
                <th>Tue</th>
                <th>Wed</th>
                <th>Thu</th>
                <th>Fri</th>
                <th>Sat</th>
              </tr>
            </thead>
            <tbody>
              <tr><td></td><td>1</td><td>2</td><td>3</td><td>4</td><td>5</td><td>6</td></tr>
              <tr><td>7</td><td>8</td><td>9</td><td>10</td><td>11</td><td>12</td><td>13</td></tr>
              <tr><td>14</td><td>15</td><td>16</td><td>17</td><td>18</td><td>19</td><td>20</td></tr>
              <tr><td>21</td><td>22</td><td>23</td><td>24</td><td>25</td><td>26</td><td>27</td></tr>
              <tr><td>28</td><td>29</td><td>30</td><td></td><td></td><td></td><td></td></tr>
            </tbody>
          </table>
        </div>

      </div>
</body>
</html>
