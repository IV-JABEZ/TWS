<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No task selected";
    exit();
}

$id = $_GET['id'];

/* GET TASK */
$result = $conn->query("
    SELECT t.*, u.full_name AS assigned_by_name
    FROM tasks t
    JOIN users u ON t.assigned_by = u.user_id
    WHERE t.task_id='$id'
");

if ($result->num_rows == 0) {
    echo "Task not found";
    exit();
}

$task = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>View Task</title>

<?php include "../assets/employee_style.php"; ?>

<style>
.container{
    display:flex;
    justify-content:center;
    align-items:center;
    margin-top:40px;
}

.card{
    width:500px;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(12px);
    padding:25px;
    border-radius:15px;
    box-shadow:0 0 25px rgba(0,229,255,0.2);
    color:white;
}

h2{
    color:#00e5ff;
    text-align:center;
    margin-bottom:20px;
}

.row{
    margin-bottom:12px;
}

.label{
    color:#00e5ff;
    font-weight:bold;
}

.status{
    padding:6px 10px;
    border-radius:6px;
    display:inline-block;
}

.pending{ background:#ffb703; color:black; }
.in_progress{ background:#00b4d8; color:white; }
.completed{ background:#00e676; color:black; }

.priority-urgent{ color:#ff3b3b; font-weight:bold; }
.priority-high{ color:#ffb703; font-weight:bold; }
.priority-normal{ color:#00e5ff; }

img{
    width:100%;
    border-radius:10px;
    margin-top:10px;
    transition:0.3s;
}

/* hover effect */
img:hover{
    transform:scale(1.02);
    box-shadow:0 0 15px rgba(0,229,255,0.4);
}
</style>

</head>

<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

<div class="container">

<div class="card">

<h2>Task Details</h2>

<div class="row">
    <span class="label">Task:</span> <?= $task['task_title'] ?>
</div>

<div class="row">
    <span class="label">Assigned By:</span> <?= $task['assigned_by_name'] ?>
</div>

<div class="row">
    <span class="label">Status:</span>
    <span class="status <?= $task['task_status'] ?>">
        <?= strtoupper($task['task_status']) ?>
    </span>
</div>

<div class="row">
    <span class="label">Priority:</span>
    <span class="priority-<?= $task['priority'] ?>">
        <?= strtoupper($task['priority']) ?>
    </span>
</div>

<div class="row">
    <span class="label">Due Date:</span> <?= $task['due_date'] ?>
</div>

<div class="row">
    <span class="label">Description:</span><br>
    <?= nl2br($task['description'] ?? 'No description') ?>
</div>

<!-- ✅ CLICKABLE FILE / IMAGE -->
<div class="row">
    <span class="label">File:</span><br>

    <?php if (!empty($task['task_file'])) { ?>
        <a href="../uploads/<?= $task['task_file'] ?>" target="_blank">
            <img src="../uploads/<?= $task['task_file'] ?>" style="cursor:pointer;">
        </a>
    <?php } else { ?>
        <span style="color:#aaa;">No file</span>
    <?php } ?>
</div>

</div>

</div>

</div>

</body>
</html>