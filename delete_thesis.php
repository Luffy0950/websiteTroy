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
    $sql = "SELECT file_path FROM thesis WHERE thesis_id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $filePath = $row['file_path'];

        // Step 2: Delete the related entries from thesis_panelists table first to avoid foreign key constraint issues
        $deletePanelistsSql = "DELETE FROM thesis_panelists WHERE thesis_ID = ?";
        $deletePanelistsStmt = $conn->prepare($deletePanelistsSql);
        $deletePanelistsStmt->bind_param("i", $id);
        $deletePanelistsStmt->execute();

        // Step 3: Delete the thesis record from the database
        $deleteThesisSql = "DELETE FROM thesis WHERE thesis_id = ?";
        $deleteThesisStmt = $conn->prepare($deleteThesisSql);
        $deleteThesisStmt->bind_param("i", $id);
        
        if ($deleteThesisStmt->execute()) {
            // Step 4: Delete the file from the server if it exists
            if (file_exists($filePath)) {
                unlink($filePath); // Delete the file
            }
            $_SESSION['message'] = "✅ Thesis deleted successfully.";
        } else {
            $_SESSION['message'] = "❌ Error deleting thesis: " . $conn->error;
        }
    } else {
        $_SESSION['message'] = "❌ Thesis not found.";
    }
} else {
    $_SESSION['message'] = "❌ Invalid request.";
}

// Step 5: Redirect back to the user dashboard
header("Location: user_page.php");
exit();
?>
