<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_POST['task_id'], $_POST['status'], $_POST['description'])) {
    header("Location: my_task.php");
    exit();
}

$task_id     = (int) $_POST['task_id'];
$status      = mysqli_real_escape_string($conn, $_POST['status']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

/* GET CURRENT FILE */
$res = $conn->query("SELECT task_file FROM tasks WHERE task_id='$task_id'");
$row = $res->fetch_assoc();
$currentFile = $row['task_file'] ?? "";
$newFile     = $currentFile;

/* HANDLE FILE UPLOAD */
if (!empty($_FILES['file']['name'])) {
    $uploadDir = "../uploads/";
    $newFile   = time() . "_" . basename($_FILES['file']['name']);
    move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $newFile);
}

/* UPDATE TASK */
$sql = "
    UPDATE tasks
    SET
        task_status      = '$status',
        task_description = '$description',
        task_file        = '$newFile',
        updated_at       = NOW()
    WHERE task_id = '$task_id'
";

if ($conn->query($sql)) {
    $_SESSION['task_update_success'] = "Task updated successfully!";
    header("Location: my_task.php");
} else {
    $_SESSION['task_update_error'] = "Update failed: " . $conn->error;
    header("Location: my_task.php");
}
exit();
?>