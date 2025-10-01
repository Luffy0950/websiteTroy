<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

if (isset($_POST['update'])) {
    $new_name = $_POST['name'];
    $new_password = $_POST['password'];

    if (!empty($new_name)) {
        $update_name = $conn->prepare("UPDATE users SET name=? WHERE email=?");
        $update_name->bind_param("ss", $new_name, $email);
        $update_name->execute();
    }

    if (!empty($new_password)) {
        $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
        
        // Check if password hash was successful
        if ($hashed_password !== false) {
            $update_password = $conn->prepare("UPDATE users SET password=? WHERE email=?");
            $update_password->bind_param("ss", $hashed_password, $email);
            $update_password->execute();
        } else {
            echo "<script>alert('Password hashing failed.');</script>";
        }
    }

    echo "<script>alert('Settings updated successfully'); window.location.href='user_settings.php';</script>";
    exit();
}

$user = $conn->query("SELECT * FROM users WHERE email='$email'")->fetch_assoc();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Settings</title>
    <link rel="stylesheet" href="settings.css">
</head>
<body>

<div class="settings-wrapper">
    <h2>⚙ User Settings</h2>

    <form method="post">
        <div class="form-group">
            <label>Email:</label>
            <input type="email" value="<?php echo $user['email']; ?>" readonly>
        </div>

        <div class="form-group">
            <label>Full Name:</label>
            <input type="text" name="name" value="<?php echo $user['name']; ?>" required>
        </div>

        <div class="form-group">
            <label>New Password:</label>
            <input type="password" name="password" placeholder="Leave blank to keep current">
        </div>

        <button type="submit" name="update">Update Settings</button>
        <a href="user_page.php" class="back-link">← Back to Dashboard</a>
    </form>
</div>

</body>
</html>
