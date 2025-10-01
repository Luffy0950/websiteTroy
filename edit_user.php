<?php
session_start();
include 'config.php';

// Redirect if not logged in
if (!isset($_SESSION['email'])) {
    header("Location: user_page.php");
    exit();
}

// Get user ID from URL
if (!isset($_GET['id'])) {
    $_SESSION['message'] = "❌ No user selected.";
    header("Location: admin_settings.php");
    exit();
}

$id = intval($_GET['id']);
$user = null;

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = $_POST['name'];
    $email = $_POST['email'];
    $role  = $_POST['role'];

    $updateSql = "UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?";
    $stmt = $conn->prepare($updateSql);
    $stmt->bind_param("sssi", $name, $email, $role, $id);

    if ($stmt->execute()) {
        $_SESSION['message'] = "✅ User updated successfully.";
        header("Location: admin_settings.php");
        exit();
    } else {
        $error = "❌ Failed to update user.";
    }
} else {
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows == 0) {
        $_SESSION['message'] = "❌ User not found.";
        header("Location: admin_settings.php");
        exit();
    }

    $user = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit User</title>
</head>
<body>
    <h2>Edit User</h2>

    <?php if (isset($error)) echo "<p style='color:red;'>$error</p>"; ?>

    <form action="" method="POST">
        <label>Name:</label><br>
        <input type="text" name="name" value="<?= htmlspecialchars($user['name']) ?>" required><br><br>

        <label>Email:</label><br>
        <input type="email" name="email" value="<?= htmlspecialchars($user['email']) ?>" required><br><br>

        <label>Role:</label><br>
        <select name="role" required>
            <option value="user" <?= $user['role'] == 'student' ? 'selected' : '' ?>>Student</option>
            <option value="adviser" <?= $user['role'] == 'adviser' ? 'selected' : '' ?>>Teacher</option>
            <option value="admin" <?= $user['role'] == 'admin' ? 'selected' : '' ?>>Admin</option>
        </select><br><br>

        <button type="submit">Update User</button>
        <a href="admin_settings.php">Cancel</a>
    </form>
</body>
</html>
