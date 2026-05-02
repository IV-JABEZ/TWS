<?php
session_start();
include "../includes/db.php";

/* SECURITY CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

if (isset($_POST['update_status'])) {

    $task_id = $_POST['task_id'];
    $status = $_POST['status'];

    $conn->query("
        UPDATE tasks 
        SET task_status='$status'
        WHERE task_id='$task_id'
    ");
}

header("Location: dashboard.php");
exit();
?>