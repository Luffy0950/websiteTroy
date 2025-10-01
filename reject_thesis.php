<?php
session_start();
include 'config.php'; // Database connection

// Check if admin is logged in
if (!isset($_SESSION['email']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

// Check if thesis ID is provided
if (isset($_GET['id'])) {
    $thesis_id = intval($_GET['id']); // Thesis ID from the URL

    // Step 1: Fetch thesis details to get the student's email and thesis title
    $stmt = $conn->prepare("SELECT email, title FROM thesis WHERE thesis_id = ?");
    $stmt->bind_param("i", $thesis_id);
    $stmt->execute();
    $stmt->bind_result($student_email, $thesis_title);
    $stmt->fetch();
    $stmt->close();

    if ($student_email) {
        // Step 2: Update the thesis status to 'rejected'
        $stmt = $conn->prepare("UPDATE thesis SET status = 'rejected' WHERE thesis_id = ?");
        $stmt->bind_param("i", $thesis_id);
        $stmt->execute();
        $stmt->close();

        // Step 3: Create a notification for the student
        $message = "Your thesis titled '$thesis_title' has been rejected. Please review and resubmit if necessary.";
        $stmt = $conn->prepare("INSERT INTO notifications (email, message) VALUES (?, ?)");
        $stmt->bind_param("ss", $student_email, $message);
        $stmt->execute();
        $stmt->close();

        // Redirect to admin page (or wherever you want)
        header("Location: admin_page.php?message=Thesis rejected and notification sent.");
        exit();
    } else {
        // If thesis not found
        header("Location: admin_page.php?message=Thesis not found.");
        exit();
    }
} else {
    // If thesis ID is not provided
    header("Location: admin_page.php?message=No thesis ID provided.");
    exit();
}
?>
