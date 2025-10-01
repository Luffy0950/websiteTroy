<?php
session_start();

// Check if user is logged in and has the role of admin
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: index.php");
    exit();
}

include 'config.php';

// Fetch admin details from the database
$email = $_SESSION['email'];
$query = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($query);
$admin = $result->fetch_assoc();

// Handle form submission for updating settings
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update Profile
    if (isset($_POST['updateProfile'])) {
        $name = $_POST['name'];
        $password = $_POST['password'];

        $updateQuery = "UPDATE users SET name='$name', password='$password' WHERE email='$email'";
        if ($conn->query($updateQuery)) {
            $message = "Profile updated successfully!";
        } else {
            $message = "Error updating profile.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Settings</title>
    <link rel="stylesheet" href="admin_settings.css">
</head>
<body>

<div class="sidebar">
    <h2>Admin Panel</h2>
    <ul>
        <li><a href="admin_page.php">🏠 Dashboard</a></li>
        <li><a href="admin_settings.php">⚙ Settings</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<div class="main">
    <h1>Admin Settings</h1>

    <!-- Display success or error message -->
    <?php if (isset($message)) { echo "<p class='message'>$message</p>"; } ?>

    <div class="settings-container">
        <!-- Update Profile Section -->
        <div class="settings-section">
            <h2>Update Profile</h2>
            <form method="POST" action="admin_settings.php">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" value="<?php echo htmlspecialchars($admin['name']); ?>" required>

                <label for="password">New Password:</label>
                <input type="password" id="password" name="password" required>

                <button type="submit" name="updateProfile" class="btn-update">Update Profile</button>
            </form>
        </div>

        <!-- General Settings Section -->
        <div class="settings-section">
            <h2>General Settings</h2>
            <ul>
                <li><a href="#">📩 Email Notifications</a></li>
                <li><a href="#">🔒 Change Admin Password</a></li>
                <li><a href="#">🌐 Site Configuration</a></li>
            </ul>
        </div>

        <!-- Manage Users Section -->
        <div class="settings-section">
            <h2>Manage Users</h2>
            <ul>
                <li><a href="manage_users.php">👤 View All Users</a></li>
                <li><a href="add_user.php">➕ Add New User</a></li>
                <li><a href="delete_user.php">🗑️ Delete User</a></li>
            </ul>
        </div>
    </div>
</div>

</body>
</html>
