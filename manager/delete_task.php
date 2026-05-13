<?php
session_start();
include "../includes/db.php";


    $id = (int)$_POST['task_id']; // cast to integer for safety

    // Prepare the statement
    $conn->query("DELETE FROM tasks WHERE task_id = $id");
    

    header("Location: manager_dashboard.php");
    exit();
?>