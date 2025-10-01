<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: index.php");
    exit();
}

$role = $_SESSION['role'];
$name = $_SESSION['name'];
$email = $_SESSION['email']; 
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?php echo ucfirst($role); ?> Dashboard</title>
    <link rel="stylesheet" href="teacher.css">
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
    <h1>Welcome, <span><?php echo htmlspecialchars($name); ?></span> (<?php echo ucfirst($role); ?>)</h1>

    <div class="container">
        <h2>📄 Thesis Submissions</h2>

        <table border="1" cellpadding="10" cellspacing="0">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Student</th>
                    <th>Status</th>
                    <th>Assigned Panelist</th>
                    <th>English Critic</th> <!-- New column for English Critic -->
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php
                // Modify query to filter by teacher_email for teachers
                if ($role === 'teacher') {
                    $query = "SELECT t.*, u.name AS panelist_name, c.name AS critic_name
                              FROM thesis t
                              LEFT JOIN thesis_panelists tp ON t.thesis_id = tp.thesis_ID
                              LEFT JOIN users u ON tp.panelist_id = u.id
                              LEFT JOIN users c ON t.critic_email = c.email  -- Join for critic
                              WHERE t.teacher_email = ?";
                    $stmt = $conn->prepare($query);
                    $stmt->bind_param("s", $email);  // Bind the teacher's email to filter
                    $stmt->execute();
                    $result = $stmt->get_result();
                } else {
                    // Admin or others can see all
                    $query = "SELECT t.*, u.name AS panelist_name, c.name AS critic_name
                              FROM thesis t
                              LEFT JOIN thesis_panelists tp ON t.thesis_id = tp.thesis_ID
                              LEFT JOIN users u ON tp.panelist_id = u.id
                              LEFT JOIN users c ON t.critic_email = c.email";   
                    $result = $conn->query($query);
                }

                while ($row = $result->fetch_assoc()):
                    $status = trim($row['status']);
                    $panelist_name = $row['panelist_name'] ? $row['panelist_name'] : 'Not Assigned'; // Show 'Not Assigned' if no panelist
                    $critic_name = $row['critic_name'] ? $row['critic_name'] : 'No English Critic Assigned'; // Show critic's name or default message
                ?>
                <tr>
                    <td><?php echo htmlspecialchars($row['title']); ?></td>
                    <td><?php echo htmlspecialchars($row['upload_by']); ?></td>
                    <td><?php echo htmlspecialchars($status); ?></td>
                    <td><?php echo htmlspecialchars($panelist_name); ?></td> <!-- Panelist name here -->
                    <td><?php echo htmlspecialchars($critic_name); ?></td> <!-- English Critic here -->
                    <td class="actions">
                        <a href="view_thesis.php?thesis_id=<?php echo $row['thesis_id']; ?>" class="view-btn">👁️ View</a>

                        <?php if ($role === 'admin'): ?>
                            <?php if (strcasecmp($status, 'Pending') == 0): ?>
                                <a href="approve_thesis.php?id=<?php echo $row['thesis_id']; ?>" class="approve-btn">✅ Approve</a>
                                <a href="reject_thesis.php?id=<?php echo $row['thesis_id']; ?>" class="reject-btn">❌ Reject</a>
                            <?php else: ?>
                                <span class="approved-status"><?php echo $status; ?></span>
                            <?php endif; ?>
                            <a href="delete_thesis.php?id=<?php echo $row['thesis_id']; ?>" onclick="return confirm('Are you sure you want to delete this thesis?')" class="delete-btn">🗑️ Delete</a>

                        <?php elseif ($role === 'teacher'): ?>
                            <a href="add_remarks.php?id=<?php echo $row['thesis_id']; ?>" class="remarks-btn">📝 Add Remarks</a>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

    </div>
</div>

</body>
</html>
