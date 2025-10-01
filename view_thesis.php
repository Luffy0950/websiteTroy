<?php
// Start session
session_start();

// Check if user is logged in
if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

// Connect to database
include 'config.php';

// Check if thesis_id is passed
if (!isset($_GET['thesis_id'])) {
    echo "No thesis selected.";
    exit();
}

// Secure the input
$thesis_id = intval($_GET['thesis_id']);

// Fetch thesis from database
$sql = "SELECT * FROM thesis WHERE thesis_id = $thesis_id";
$result = $conn->query($sql);

if ($result->num_rows == 0) {
    echo "Thesis not found.";
    exit();
}

$thesis = $result->fetch_assoc();

// Determine dashboard link based on user role
$role = $_SESSION['role'];
$dashboard_link = "#"; // default
switch ($role) {
    case 'admin':
        $dashboard_link = 'admin_page.php';
        break;
    case 'teacher':
        $dashboard_link = 'teacher_page.php';
        break;
    case 'user':
        $dashboard_link = 'user_page.php';
        break;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>View Thesis</title>
    <link rel="stylesheet" href="view.css">
</head>
<body>

<div class="container">
    <h1>View Thesis Details</h1>

    <div class="thesis-details">
        <p><strong>File Name:</strong> <?php echo htmlspecialchars($thesis['file_name']); ?></p>
        <p><strong>Uploaded By:</strong> <?php echo htmlspecialchars($thesis['email']); ?></p>
        <p><strong>Upload Date:</strong> 
            <?php echo date('F d, Y', strtotime($thesis['upload_Date'])); ?>
        </p>
        <p><strong>File:</strong></p>
<a href="<?php echo htmlspecialchars($thesis['file_path']); ?>" target="_blank" class="btn-view">👁 View File</a> 
<a href="download.php?file=<?php echo urlencode(basename($thesis['file_path'])); ?>" class="btn-download">⬇ Download</a>


        </p>
    </div>

    <a href="<?php echo $dashboard_link; ?>" class="panel-button">Back to Dashboard</a>
</div>

</body>
</html>
