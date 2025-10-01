<?php
session_start();

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

include 'config.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo ucfirst($_SESSION['role']); ?> Dashboard</title>
    <link rel="stylesheet" href="admin.css">
</head>
<body>

<div class="sidebar">
    <h2><?php echo ucfirst($_SESSION['role']); ?> Panel</h2>
    <ul>
        <li><a href="admin_page.php">🏠 Dashboard</a></li>
        <li><a href="admin_settings.php">⚙ Settings</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<div class="main">
    <h1>Welcome, <span><?php echo $_SESSION['name']; ?></span> (<?php echo ucfirst($_SESSION['role']); ?>)</h1>

    <div class="container">
        <h2>Thesis Submissions</h2>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Student</th>
                    <th>Status</th>
                    <th>Assigned Panelists</th> 
                    <th>English Critic</th> 
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
<?php
// Full query with panelists and critic
$query = "
    SELECT 
        t.thesis_id, 
        t.title, 
        t.upload_by, 
        t.status, 
        GROUP_CONCAT(DISTINCT u.name SEPARATOR ', ') AS panelists,
        c.name AS critic_name
    FROM thesis t
    LEFT JOIN thesis_panelists tp ON t.thesis_id = tp.thesis_ID
    LEFT JOIN users u ON tp.panelist_id = u.id
    LEFT JOIN users c ON t.critic_email = c.email
    GROUP BY t.thesis_id
";

$result = $conn->query($query);

while ($row = $result->fetch_assoc()) {
?>
    <tr>
        <td><?php echo htmlspecialchars($row['title']); ?></td>
        <td><?php echo htmlspecialchars($row['upload_by']); ?></td>
        <td><?php echo htmlspecialchars($row['status']); ?></td>
        <td><?php echo $row['panelists'] ? htmlspecialchars($row['panelists']) : "No Panelists Assigned"; ?></td>
        <td><?php echo $row['critic_name'] ? htmlspecialchars($row['critic_name']) : "No English Critic Assigned"; ?></td>
        <td class="actions">
            <a href="view_thesis.php?thesis_id=<?php echo $row['thesis_id']; ?>" class="view-btn">View</a>

            <?php if ($_SESSION['role'] === 'admin' && strcasecmp(trim($row['status']), 'Pending') == 0): ?>
                <a href="approve_thesis.php?id=<?php echo $row['thesis_id']; ?>" class="approve-btn">Approve</a>
                <a href="reject_thesis.php?id=<?php echo $row['thesis_id']; ?>" class="reject-btn">Reject</a>
                <a href="assign_panelist.php?thesis_id=<?php echo $row['thesis_id']; ?>" class="assign-btn">Assign Panelist</a>
            <?php endif; ?>
        </td>
    </tr<?php
}
?>
            </tbody>
        </table>
    </div>
</div>

</body>
</html>
