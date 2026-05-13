<?php
session_start();
include "../includes/db.php";

/* CHECK LOGIN */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

/* VALIDATION */
if (!isset($_POST['task_id'], $_POST['status'], $_POST['description'])) {
    echo "Invalid request";
    exit();
}

$task_id = mysqli_real_escape_string($conn, $_POST['task_id']);
$status = mysqli_real_escape_string($conn, $_POST['status']);
$description = mysqli_real_escape_string($conn, $_POST['description']);

/* GET CURRENT FILE */
$res = $conn->query("SELECT task_file FROM tasks WHERE task_id='$task_id'");
$row = $res->fetch_assoc();

$currentFile = $row['task_file'] ?? "";

/* HANDLE FILE UPLOAD */
$newFile = $currentFile;

if (!empty($_FILES['file']['name'])) {
    $uploadDir = "../uploads/";
    $newFile = time() . "_" . basename($_FILES['file']['name']);

    move_uploaded_file($_FILES['file']['tmp_name'], $uploadDir . $newFile);
}

/* UPDATE TASK */
$sql = "
    UPDATE tasks 
    SET 
        task_status = '$status',
        task_description = '$description',
        task_file = '$newFile',
        updated_at = NOW()
    WHERE task_id = '$task_id'
";

if ($conn->query($sql)) {
    echo "<script>
        alert('Task updated successfully!');
        window.location.href='employee_dashboard.php';
    </script>";
} else {
    echo "Error: " . $conn->error;
}
?>