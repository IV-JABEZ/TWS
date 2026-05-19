<?php
session_start();
include "includes/db.php";

if (isset($_POST['register'])) {
    $full_name      = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email          = mysqli_real_escape_string($conn, $_POST['email']);
    $raw_password   = $_POST['password'];
    $role           = mysqli_real_escape_string($conn, $_POST['role']);
    $specialization = !empty($_POST['specialization'])
        ? mysqli_real_escape_string($conn, $_POST['specialization'])
        : NULL;

    // ── PASSWORD RULES ─────────────────────────────────────────────
    $errors = [];

    if (strlen($raw_password) < 8) {
        $errors[] = "At least 8 characters.";
    }
    if (!preg_match('/[a-z]/', $raw_password)) {
        $errors[] = "At least one lowercase letter (a-z).";
    }
    if (!preg_match('/[A-Z]/', $raw_password)) {
        $errors[] = "At least one uppercase letter (A-Z).";
    }
    if (!preg_match('/[0-9]/', $raw_password)) {
        $errors[] = "At least one number (0-9).";
    }
    if (!preg_match('/[^a-zA-Z0-9]/', $raw_password)) {
        $errors[] = "At least one special character (!@#$%^&*).";
    }

    if (!empty($errors)) {
        $_SESSION['password_errors'] = $errors;
        $_SESSION['old_input'] = [
            'full_name' => $_POST['full_name'],
            'email'     => $_POST['email'],
            'role'      => $_POST['role'],
            'specialization' => $_POST['specialization'] ?? '',
        ];
        header("Location: index.php#register");
        exit();
    }
    // ───────────────────────────────────────────────────────────────

    $password = password_hash($raw_password, PASSWORD_DEFAULT);

    // CHECK IF EMAIL EXISTS
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");

    if ($check->num_rows > 0) {
        $_SESSION['register_error'] = "Email already exists!";
        $_SESSION['old_input'] = [
            'full_name' => $_POST['full_name'],
            'email'     => $_POST['email'],
            'role'      => $_POST['role'],
            'specialization' => $_POST['specialization'] ?? '',
        ];
        header("Location: index.php#register");
        exit();
    }

    // INSERT NEW USER
    $insert = $conn->query("
        INSERT INTO users (full_name, email, password, role, specialization)
        VALUES ('$full_name', '$email', '$password', '$role',
                " . ($specialization ? "'$specialization'" : "NULL") . ")
    ");

    if ($insert) {
        $_SESSION['register_success'] = "Registration successful! Please login.";
        header("Location: index.php");
    } else {
        $_SESSION['register_error'] = "Registration failed! " . $conn->error;
        header("Location: index.php#register");
    }
    exit();

} else {
    header("Location: index.php");
    exit();
}
?>