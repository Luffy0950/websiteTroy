<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email']) || $_SESSION['role'] !== 'admin') {
    header("Location: index.php");
    exit();
}

if (!isset($_GET['thesis_id'])) {
    echo "❌ Error: Thesis ID is missing.";
    exit();
}

$thesis_id = $_GET['thesis_id'];

// Fetch teachers as panelists
$panelists = [];
$result = $conn->query("SELECT id, name FROM users WHERE role = 'teacher'");
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $panelists[] = $row;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $panelist_id = $_POST['panelist_id'];

    // Example INSERT query (make sure to match column names)
    $stmt = $conn->prepare("INSERT INTO thesis_panelists (thesis_ID, Panelist_id, date_assigned) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $thesis_id, $panelist_id);

    if ($stmt->execute()) {
        echo "✅ Panelist assigned successfully!";
    } else {
        echo "❌ Error: " . $conn->error;
    }
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
<link rel="stylesheet" href="assign.css">

    <meta charset="UTF-8">
    <title>Assign Panelist</title>
</head>
<body>
    <h2>Assign Panelist for Thesis ID: <?php echo $thesis_id; ?></h2>
    <form method="POST">
        <label for="panelist_id">Select Panelist:</label>
        <select name="panelist_id" id="panelist_id" required>
            <option value="">-- Select Panelist --</option>
            <?php foreach ($panelists as $panelist): ?>
                <option value="<?php echo $panelist['id']; ?>"> <!-- Fixed user_id to id -->
                    <?php echo htmlspecialchars($panelist['name']); ?>
                </option>
            <?php endforeach; ?>
        </select>
        <button type="submit">Assign</button>
    </form>
     <!-- Back to Dashboard button -->
     <div class="back-btn-container" style="margin-top: 20px; text-align: center;">
        <a href="admin_page.php" class="back-btn" style="text-decoration: none; background-color: #4CAF50; color: white; padding: 10px 20px; border-radius: 5px; font-size: 16px;">Back to Dashboard</a>
    </div>
</body>
</html>
