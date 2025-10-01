<?php
session_start();
include 'config.php';

if (!isset($_SESSION['email'])) {
    exit();
}

$email = $_SESSION['email'];

$stmt = $conn->prepare("UPDATE notifications SET is_read = 1 WHERE user_email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$stmt->close();
