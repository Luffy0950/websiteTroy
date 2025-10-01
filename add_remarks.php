<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: admin_page.php");
    exit();
}

$role = $_SESSION['role'];
$name = $_SESSION['name'];

// Get thesis ID from URL
if (isset($_GET['id'])) {
    $thesis_id = $_GET['id'];
} else {
    header("Location: admin_page.php");
    exit();
}

// Fetch thesis details
$query = "SELECT * FROM thesis WHERE thesis_id = ?";
$stmt = $conn->prepare($query);
$stmt->bind_param("i", $thesis_id);
$stmt->execute();
$result = $stmt->get_result();
$thesis = $result->fetch_assoc();

if (!$thesis) {
    header("Location: admin_page.php");
    exit();
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['remarks'])) {
    $remarks = htmlspecialchars($_POST['remarks']);
    $user_email = $thesis['email']; // Student's email

    if (empty($user_email)) {
        $message = "Error: Thesis has no associated student email.";
    } else {
        // Update remarks in thesis
        $update_query = "UPDATE thesis SET remarks = ? WHERE thesis_id = ?";
        $update_stmt = $conn->prepare($update_query);
        $update_stmt->bind_param("si", $remarks, $thesis_id);

        if ($update_stmt->execute()) {
            // Send notification to student
            $notif_message = "Your thesis titled '" . htmlspecialchars($thesis['title']) . "' has new remarks: '$remarks'.";
            $notification_query = "INSERT INTO notifications (email, message, is_read, created_at) VALUES (?, ?, 0, NOW())";
            $notification_stmt = $conn->prepare($notification_query);
            $notification_stmt->bind_param("ss", $user_email, $notif_message);
            $notification_stmt->execute();

            $message = "Remarks added and notification sent successfully!";
        } else {
            $message = "Failed to add remarks. Please try again.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Remarks - <?php echo ucfirst($role); ?> Panel</title>
    <link rel="stylesheet" href="remarks.css">
</head>
<body>

<div class="sidebar">
    <h2><?php echo ucfirst($role); ?> Panel</h2>
    <ul>
        <li><a href="dashboard.php">🏠 Dashboard</a></li>
        <li><a href="#">⚙️ Settings</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<div class="main">
    <h1>Add Remarks for Thesis: <span><?php echo htmlspecialchars($thesis['title']); ?></span></h1>

    <?php if (isset($message)): ?>
        <div class="message"><?php echo $message; ?></div>
    <?php endif; ?>

    <form action="add_remarks.php?id=<?php echo $thesis_id; ?>" method="POST">
        <div class="form-group">
            <label for="remarks">Remarks:</label>
            <textarea id="remarks" name="remarks" rows="5" required><?php echo htmlspecialchars($thesis['remarks']); ?></textarea>
        </div>

        <div class="form-group">
            <button type="submit">Add Remarks</button>
        </div>
    </form>
</div>

</body>
</html>
