<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   SEARCH + FILTER
========================= */
$search = "";
$status_filter = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

if (isset($_GET['status'])) {
    $status_filter = $_GET['status'];
}

/* =========================
   COUNTS
========================= */
$total = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id'")->fetch_assoc()['c'];

$pending = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='pending'")->fetch_assoc()['c'];

$done = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='completed'")->fetch_assoc()['c'];

/* =========================
   TASK QUERY
========================= */
$query = "
    SELECT t.*, u.full_name 
    FROM tasks t
    JOIN users u ON t.assigned_to = u.user_id
    WHERE t.assigned_by='$user_id'
";

if (!empty($search)) {
    $query .= " AND t.task_title LIKE '%$search%'";
}

if (!empty($status_filter)) {
    $query .= " AND t.task_status='$status_filter'";
}

$query .= " ORDER BY t.task_id DESC";

$tasks = $conn->query($query);

/* =========================
   LOAD TASK FOR EDIT MODAL
========================= */
$edit_task = null;
$users = $conn->query("SELECT * FROM users WHERE role='employee'");

if (isset($_GET['edit_id'])) {
    $edit_id = $_GET['edit_id'];
    $res = $conn->query("SELECT * FROM tasks WHERE task_id='$edit_id'");
    if ($res->num_rows > 0) {
        $edit_task = $res->fetch_assoc();
    }
}

/* =========================
   UPDATE TASK (FROM MODAL)
========================= */
if (isset($_POST['update_task'])) {

    $id = $_POST['task_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $user = $_POST['assigned_to'];
    $due = $_POST['due_date'];

    $file_name = $_POST['old_file'];

    if (!empty($_FILES['task_file']['name'])) {
        $file_name = time() . "_" . $_FILES['task_file']['name'];
        move_uploaded_file($_FILES['task_file']['tmp_name'], "../uploads/" . $file_name);
    }

    $conn->query("
        UPDATE tasks SET
        task_title='$title',
        assigned_to='$user',
        due_date='$due',
        task_file='$file_name'
        WHERE task_id='$id'
    ");

    header("Location: manager_dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Manager Dashboard</title>
<?php include "../assets/manager_style.php"; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* MODAL */
.modal{
    display: <?= $edit_task ? 'block' : 'none' ?>;
    position: fixed;
    z-index: 999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background: rgba(0,0,0,0.7);
}

.modal-content{
    background: rgba(255,255,255,0.1);
    backdrop-filter: blur(12px);
    width: 450px;
    margin: 5% auto;
    padding: 25px;
    border-radius: 12px;
    color: white;
}

/* FORM */
.modal-content input,
.modal-content select{
    width: 100%;
    padding: 10px;
    margin: 8px 0;
    border-radius: 8px;
    border: none;
}

/* CLOSE */
.close{
    float:right;
    font-size:24px;
    cursor:pointer;
    color:#00e5ff;
}

/* IMAGE */
.preview{
    width:80px;
    height:80px;
    object-fit:cover;
    border-radius:10px;
}
</style>
</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

<h2 style="font-family:Orbitron;color:#00e5ff;">Manager Dashboard</h2>

<!-- SEARCH + FILTER -->
<div style="display:flex; gap:10px; flex-wrap:wrap; margin-bottom:15px;">

<form method="GET" style="display:flex; gap:10px;">
    <input type="text" name="search" class="input" placeholder="Search..."
    value="<?= htmlspecialchars($search) ?>">

    <input type="hidden" name="status" value="<?= $status_filter ?>">

    <button class="btn"><i class="fa fa-search"></i></button>
</form>

<div style="display:flex; gap:10px;">
    <a class="filter <?= $status_filter==''?'active-filter':'' ?>" href="?search=<?= urlencode($search) ?>">All</a>
    <a class="filter <?= $status_filter=='pending'?'active-filter':'' ?>" href="?status=pending&search=<?= urlencode($search) ?>">Pending</a>
    <a class="filter <?= $status_filter=='in_progress'?'active-filter':'' ?>" href="?status=in_progress&search=<?= urlencode($search) ?>">In Progress</a>
    <a class="filter <?= $status_filter=='completed'?'active-filter':'' ?>" href="?status=completed&search=<?= urlencode($search) ?>">Completed</a>
</div>

</div>

<!-- TABLE -->
<table>
<tr>
<th>Task</th>
<th>Employee</th>
<th>Status</th>
<th>Due</th>
<th>File</th>
<th>Action</th>
</tr>

<?php while($t = $tasks->fetch_assoc()){ ?>
<tr>
    <td><?= $t['task_title'] ?></td>
    <td><?= $t['full_name'] ?></td>
    <td><span class="status <?= $t['task_status'] ?>"><?= $t['task_status'] ?></span></td>
    <td><?= $t['due_date'] ?></td>
    <td>
        <?php if($t['task_file']){ ?>
            <img src="../uploads/<?= $t['task_file'] ?>" class="preview">
        <?php } ?>
    </td>
<td style="text-align:center; white-space:nowrap;">

    <!-- EDIT (OPENS MODAL) -->
    <a href="?edit_id=<?= $t['task_id'] ?>" class="icon edit">
        <i class="fa-solid fa-pen-to-square"></i>
    </a>

    <!-- DELETE (RESTORED) -->
    <a href="delete_task.php?id=<?= $t['task_id'] ?>" 
       onclick="return confirm('Are you sure you want to delete this task?')" 
       class="icon delete">
        <i class="fa-solid fa-trash"></i>
    </a>

</td>
</tr>
<?php } ?>
</table>

</div>

<!-- ================= MODAL ================= -->
<?php if($edit_task){ ?>
<div class="modal">
<div class="modal-content">

<span class="close" onclick="window.location='manager_dashboard.php'">&times;</span>

<h3>Edit Task</h3>

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="task_id" value="<?= $edit_task['task_id'] ?>">
<input type="hidden" name="old_file" value="<?= $edit_task['task_file'] ?>">

<input type="text" name="title" value="<?= $edit_task['task_title'] ?>" required>

<select name="assigned_to">
<?php while($u = $users->fetch_assoc()){ ?>
<option value="<?= $u['user_id'] ?>"
<?= $u['user_id']==$edit_task['assigned_to']?'selected':'' ?>>
<?= $u['full_name'] ?>
</option>
<?php } ?>
</select>

<input type="date" name="due_date" value="<?= $edit_task['due_date'] ?>">

<p>Current File:</p>
<?php if($edit_task['task_file']){ ?>
<img src="../uploads/<?= $edit_task['task_file'] ?>" class="preview">
<?php } ?>

<input type="file" name="task_file">

<button type="submit" name="update_task" class="btn">Update</button>

</form>

</div>
</div>
<?php } ?>

</body>
</html>