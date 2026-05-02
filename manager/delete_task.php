<?php
session_start();
include "../includes/db.php";

if(isset($_GET['id'])){
$id = $_GET['id'];

$conn->query("DELETE FROM tasks WHERE task_id='$id'");

header("Location: manager_dashboard.php");
}
?>