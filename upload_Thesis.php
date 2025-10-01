<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];
$remarks = "";

// Get last uploaded remarks
$remark_query = "SELECT remarks FROM thesis WHERE email = ? ORDER BY upload_date DESC LIMIT 1";
$stmt = $conn->prepare($remark_query);
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->bind_result($remarks);
$stmt->fetch();
$stmt->close();

// Get teachers list
$teacher_query = "SELECT email, name FROM users WHERE role = 'teacher'";
$teacher_result = $conn->query($teacher_query);

// Upload handler
if (isset($_POST['submit'])) {
    $fileName = $_FILES['thesis_file']['name'];
    $fileTmp = $_FILES['thesis_file']['tmp_name'];
    $fileType = mime_content_type($fileTmp);
    $allowedTypes = ['application/pdf', 'application/vnd.openxmlformats-officedocument.wordprocessingml.document'];

    if (!in_array($fileType, $allowedTypes)) {
        echo "<script>alert('Only PDF or DOCX files are allowed.'); window.history.back();</script>";
        exit();
    }

    $title = $_POST['title'];
    $upload_by = $_POST['upload_by'];
    $teacher_email = $_POST['teacher_email'];
    $critic_email = $_POST['critic_email'];
    $uploadDate = date('Y-m-d');
    $uploadFolder = 'uploads/';
    $filePath = $uploadFolder . basename($fileName);
    $status = 'pending';

    if (move_uploaded_file($fileTmp, $filePath)) {
        $stmt = $conn->prepare("INSERT INTO thesis 
            (file_name, file_path, email, upload_date, title, upload_by, teacher_email, critic_email, status) 
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssssssss", $fileName, $filePath, $email, $uploadDate, $title, $upload_by, $teacher_email, $critic_email, $status);

        if ($stmt->execute()) {
            echo "<script>alert('Upload successful!'); window.location.href='user_page.php';</script>";
        } else {
            echo "Database error: " . $conn->error;
        }

        $stmt->close();
    } else {
        echo "Upload failed!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Upload Thesis</title>
    <link rel="stylesheet" href="upload.css">
</head>
<body>

<div class="upload-wrapper">
    <form action="upload_Thesis.php" method="post" enctype="multipart/form-data" class="upload-form">
        <h2>📚 Upload Your Thesis</h2>

        <?php if ($remarks): ?>
        <div class="remarks-box">
            <strong>Remarks on last upload:</strong>
            <p><?php echo htmlspecialchars($remarks); ?></p>
        </div>
        <?php endif; ?>

        <div class="form-group">
            <label>Thesis Title</label>
            <input type="text" name="title" required>
        </div>

        <div class="form-group">
            <label>Uploaded By (Student Name)</label>
            <input type="text" name="upload_by" required>
        </div>

        <div class="form-group">
            <label>Your Email</label>
            <input type="email" value="<?php echo $email; ?>" readonly>
            <input type="hidden" name="email" value="<?php echo $email; ?>">
        </div>

        <div class="form-group">
            <label>Select Teacher (Adviser)</label>
            <select name="teacher_email" required>
                <option value="">-- Select Adviser --</option>
                <?php
                if ($teacher_result && $teacher_result->num_rows > 0) {
                    // Reset the pointer in case it was already fetched
                    $teacher_result->data_seek(0);
                    while ($row = $teacher_result->fetch_assoc()) {
                        echo '<option value="' . $row['email'] . '">' . htmlspecialchars($row['name']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Select English Critic</label>
            <select name="critic_email" required>
                <option value="">-- Select English Critic --</option>
                <?php
                // Re-run the same query for critic selection
                $critic_result = $conn->query($teacher_query);
                if ($critic_result && $critic_result->num_rows > 0) {
                    while ($row = $critic_result->fetch_assoc()) {
                        echo '<option value="' . $row['email'] . '">' . htmlspecialchars($row['name']) . '</option>';
                    }
                }
                ?>
            </select>
        </div>

        <div class="form-group">
            <label>Select Thesis File</label>
            <input type="file" name="thesis_file" required>
        </div>

        <button type="submit" name="submit">Upload Thesis</button>
        <a href="user_page.php" class="back-link">← Back to Dashboard</a>
    </form>
</div>

</body>
</html>
