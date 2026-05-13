<?php
session_start();
include "../includes/db.php";

// Only employees can access this
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'employee') {
    header("Location: ../index.php");
    exit();
}

// Only accept POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: employee_dashboard.php");
    exit();
}

// Validate task_id exists and is a positive integer
if (!isset($_POST['task_id']) || !ctype_digit($_POST['task_id'])) {
    header("Location: employee_dashboard.php?error=invalid_task");
    exit();
}

$task_id     = (int) $_POST['task_id'];
$employee_id = (int) $_SESSION['user_id'];

// Use a prepared statement — prevents deleting tasks belonging to other users
// The AND assigned_to=? clause is the critical guard: even if task_id is tampered,
// it will only delete if that task truly belongs to the logged-in employee.
$stmt = $conn->prepare(
    "DELETE FROM tasks WHERE task_id = ? AND assigned_to = ?"
);

if (!$stmt) {
    // Query failed to prepare — redirect with error
    header("Location: employee_dashboard.php?error=db_error");
    exit();
}

$stmt->bind_param("ii", $task_id, $employee_id);
$stmt->execute();

// Check if a row was actually deleted (0 = task didn't belong to this employee)
if ($stmt->affected_rows === 0) {
    $stmt->close();
    header("Location: employee_dashboard.php?error=not_found");
    exit();
}

$stmt->close();

// Preserve any active filters the user had when they clicked delete
$query_params = [];

if (!empty($_POST['search'])) {
    $query_params['search'] = $_POST['search'];
}
if (!empty($_POST['status'])) {
    $query_params['status'] = $_POST['status'];
}
if (!empty($_POST['priority'])) {
    $query_params['priority'] = $_POST['priority'];
}

$redirect = "employee_dashboard.php?deleted=1";
if (!empty($query_params)) {
    $redirect .= "&" . http_build_query($query_params);
}

header("Location: $redirect");
exit();
?>