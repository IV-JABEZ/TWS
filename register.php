<?php
session_start();
include "includes/db.php";

if (isset($_POST['register'])) {
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $email = mysqli_real_escape_string($conn, $_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = mysqli_real_escape_string($conn, $_POST['role']);
    $specialization = !empty($_POST['specialization']) ? mysqli_real_escape_string($conn, $_POST['specialization']) : NULL;

    // CHECK IF EMAIL EXISTS
    $check = $conn->query("SELECT * FROM users WHERE email='$email'");
    
    if ($check->num_rows > 0) {
        echo "<script>alert('Email already exists!'); window.location='index.php';</script>";
        exit();
    }

    // INSERT NEW USER
    $insert = $conn->query("
        INSERT INTO users (full_name, email, password, role, specialization) 
        VALUES ('$full_name', '$email', '$password', '$role', " . ($specialization ? "'$specialization'" : "NULL") . ")
    ");

    if ($insert) {
        echo "<script>alert('Registration successful! Please login.'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('Registration failed! Error: " . $conn->error . "'); window.location='index.php';</script>";
    }
} else {
    header("Location: index.php");
    exit();
}
?>