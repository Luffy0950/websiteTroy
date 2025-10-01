<?php
session_start();
require_once 'config.php';

// REGISTRATION
if (isset($_POST['register'])) {
    $name = $_POST['name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = strtolower($_POST['role']); // 'admin', 'teacher', 'student'
    $default_picture = 'default_profile.jpg'; // default profile pic

    // Check if email already exists
    $stmt = $conn->prepare("SELECT email FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $_SESSION['register_error'] = 'Email is already registered!';
        $_SESSION['active_form'] = 'register';
    } else {
        // Insert new user with default profile picture
        $stmt = $conn->prepare("INSERT INTO users (name, email, password, role, profile_picture) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $email, $password, $role, $default_picture);
        $stmt->execute();

        header("Location: index.php");
        exit();
    }
    $stmt->close();
}

// LOGIN
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password'])) {
            // Save user details in session
            $_SESSION['id'] = $user['id']; // you might need ID later
            $_SESSION['name'] = $user['name'];
            $_SESSION['email'] = $user['email'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['profile_picture'] = $user['profile_picture'];

            // Redirect based on role
            if ($user['role'] === 'admin') {
                header("Location: admin_page.php");
                exit();
            } elseif ($user['role'] === 'teacher') {
                header("Location: teacher_page.php");
                exit();
            } else {
                header("Location: user_page.php"); // students or users
                exit();
            }
        }
    }

    // If login failed
    $_SESSION['login_error'] = 'Incorrect email or password';
    $_SESSION['active_form'] = 'login';
    header("Location: index.php");
    exit();
}
?>
