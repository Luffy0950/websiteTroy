<?php
session_start();
include 'config.php'; // Database connection

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: user_page.php");
    exit();
}

// Check if ID is provided in the URL
if (isset($_GET['id'])) {
    $id = intval($_GET['id']); // Safe conversion to integer

    // Step 1: Get the file path from the database
    $sql = "SELECT * FROM users WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {

        $deleteSql = "DELETE FROM users WHERE id = ?";
        $deleteStmt = $conn->prepare($deleteSql);
        $deleteStmt->bind_param("i", $id);
        
        if ($deleteStmt->execute()) {
           
            if (file_exists($filePath)) {
                unlink($filePath);
            }
            $_SESSION['message'] = "✅ user deleted successfully.";
        } else {
            $_SESSION['message'] = "❌ Error deleting user: " . $conn->error;
        }
    } else {
        $_SESSION['message'] = "❌ user not found.";
    }
} else {
    $_SESSION['message'] = "❌ Invalid request.";
}
// Step 5: Redirect back to the admin settings page 
header("Location: admin_settings.php");
exit();
