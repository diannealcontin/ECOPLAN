<?php
session_start();
require_once 'connection.php';

$form_type = $_POST['form_type'] ?? '';

if ($form_type === 'register') {
    // SIGN UP FLOW
    $fullname = $_POST['fullname'];
    $email    = $_POST['email'];
    $password = $_POST['password'];
    $confirm  = $_POST['confirm_password'];

    if ($password !== $confirm) {
        $_SESSION['register_error'] = "Passwords do not match.";
        header("Location: Login.php");
        exit;
    }

    // Encrypt password
    $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

    // Default role = user
    $role = "user";

    $stmt = $conn->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssss", $fullname, $email, $hashedPassword, $role);

    if ($stmt->execute()) {
        $_SESSION['register_success'] = "Account created successfully! You can now login.";
    } else {
        $_SESSION['register_error'] = "Error: " . $stmt->error;
    }
    header("Location: Login.php");
    exit;

} elseif ($form_type === 'login') {
    // LOGIN FLOW
    $email    = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, full_name, password, role FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
            $_SESSION['user_id']   = $row['id'];
            $_SESSION['full_name'] = $row['full_name'];
            $_SESSION['role']      = $row['role'];

            // Redirect based on role
            if ($row['role'] === 'admin') {
                header("Location: dashboard.php");
            } else {
                header("Location: user_dashboard.php"); // or Activities.php
            }
            exit;
        } else {
            $_SESSION['login_error'] = "Invalid password.";
        }
    } else {
        $_SESSION['login_error'] = "No account found with that email.";
    }
    header("Location: Login.php");
    exit;
}
?>
