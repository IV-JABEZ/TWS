<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

$id = $_SESSION['user_id'];

/* SEARCH + FILTER */
$search = "";
$status_filter = "";
$priority_filter = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

if (isset($_GET['status'])) {
    $status_filter = $_GET['status'];
}

if (isset($_GET['priority'])) {
    $priority_filter = $_GET['priority'];
}

/* COUNTS */
$total = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='pending'")->fetch_assoc()['c'];
$done = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='completed'")->fetch_assoc()['c'];

/* QUERY FUNCTION */
function getTasks($conn, $id, $status_filter, $search, $priority) {

    $sql = "
        SELECT t.*, u.full_name 
        FROM tasks t
        JOIN users u ON t.assigned_by = u.user_id
        WHERE t.assigned_to='$id'
    ";

    if (!empty($status_filter)) {
        $sql .= " AND t.task_status='$status_filter'";
    }

    if (!empty($search)) {
        $sql .= " AND t.task_title LIKE '%$search%'";
    }

    if (!empty($priority)) {
        $sql .= " AND t.priority='$priority'";
    }

    $sql .= " ORDER BY t.task_id DESC";

    return $conn->query($sql);
}

$urgentTasks = getTasks($conn, $id, $status_filter, $search, "urgent");
$highTasks   = getTasks($conn, $id, $status_filter, $search, "high");
$normalTasks = getTasks($conn, $id, $status_filter, $search, "normal");

?>

<!DOCTYPE html>
<html>
<head>
<title><h2 style="font-family:Orbitron;color:#00e5ff;">Employee Dashboard</h2></title>
<?php include "../assets/employee_style.php"; ?>

<style>
.filter-bar {
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:15px;
}

.input {
    padding:10px;
    border-radius:8px;
    border:none;
    background:rgba(255,255,255,0.08);
    color:white;
}

.filter {
    padding:8px 14px;
    border-radius:20px;
    border:1px solid #00e5ff;
    color:#00e5ff;
    text-decoration:none;
    font-size:13px;
}

.active-filter {
    background:#00e5ff;
    color:black;
}

table {
    width:100%;
    border-collapse:collapse;
    margin-bottom:30px;
}

th, td {
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.1);
    color:white;
}

th {
    color:#00e5ff;
}

.section-title {
    color:#00e5ff;
    margin:20px 0 10px;
    font-family:Orbitron;
    font-size:14px; /* 🔽 smaller size */
    letter-spacing:1px; /* optional: cleaner look */
}

/* ACTION ICON */
.icon {
    color:#00e5ff;
    margin-right:10px;
    text-decoration:none;
}

.icon:hover {
    color:#00bcd4;
}
</style>

</head>

<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

<h2 style="color:#00e5ff;">Employee Dashboard</h2>

<!-- FILTERS -->
<div class="filter-bar">

    <form method="GET" style="display:flex; gap:10px;">
        <input type="text" name="search" class="input" placeholder="Search task title..."
            value="<?= htmlspecialchars($search) ?>">

        <input type="hidden" name="status" value="<?= $status_filter ?>">
        <input type="hidden" name="priority" value="<?= $priority_filter ?>">

        <button class="input">Search</button>
    </form>

    <div style="display:flex; gap:10px;">
        <a class="filter <?= $status_filter==''?'active-filter':'' ?>" href="?search=<?= urlencode($search) ?>">All</a>
        <a class="filter <?= $status_filter=='pending'?'active-filter':'' ?>" href="?status=pending&search=<?= urlencode($search) ?>">Pending</a>
        <a class="filter <?= $status_filter=='in_progress'?'active-filter':'' ?>" href="?status=in_progress&search=<?= urlencode($search) ?>">In Progress</a>
        <a class="filter <?= $status_filter=='completed'?'active-filter':'' ?>" href="?status=completed&search=<?= urlencode($search) ?>">Completed</a>
    </div>

</div>

<!-- TASK TABLES -->
<h3 class="section-title">URGENT TASKS</h3>
<table>
<tr>
    <th>Task</th>
    <th>Assigned By</th>
    <th>Status</th>
    <th>Due Date</th>
    <th>Action</th>
</tr>

<?php while($t = $urgentTasks->fetch_assoc()){ ?>
<tr>
    <td><?= $t['task_title'] ?></td>
    <td><?= $t['full_name'] ?></td>
    <td><?= strtoupper($t['task_status']) ?></td>
    <td><?= $t['due_date'] ?></td>
    <td>
        <a class="icon" href="view_task.php?id=<?= $t['task_id'] ?>">
            👁 View
        </a>
    </td>
</tr>
<?php } ?>
</table>

<h3 class="section-title">HIGH PRIORITY TASKS</h3>
<table>
<tr>
    <th>Task</th>
    <th>Assigned By</th>
    <th>Status</th>
    <th>Due Date</th>
    <th>Action</th>
</tr>

<?php while($t = $highTasks->fetch_assoc()){ ?>
<tr>
    <td><?= $t['task_title'] ?></td>
    <td><?= $t['full_name'] ?></td>
    <td><?= strtoupper($t['task_status']) ?></td>
    <td><?= $t['due_date'] ?></td>
    <td>
        <a class="icon" href="view_task.php?id=<?= $t['task_id'] ?>">
            👁 View
        </a>
    </td>
</tr>
<?php } ?>
</table>

<h3 class="section-title">NORMAL TASKS</h3>
<table>
<tr>
    <th>Task</th>
    <th>Assigned By</th>
    <th>Status</th>
    <th>Due Date</th>
    <th>Action</th>
</tr>

<?php while($t = $normalTasks->fetch_assoc()){ ?>
<tr>
    <td><?= $t['task_title'] ?></td>
    <td><?= $t['full_name'] ?></td>
    <td><?= strtoupper($t['task_status']) ?></td>
    <td><?= $t['due_date'] ?></td>
    <td>
        <a class="icon" href="view_task.php?id=<?= $t['task_id'] ?>">
            👁 View
        </a>
    </td>
</tr>
<?php } ?>
</table>

</div>

</body>
</html>