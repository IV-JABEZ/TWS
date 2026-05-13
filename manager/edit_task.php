<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
include "../includes/db.php";

/* SECURITY CHECK */
if (!isset($_SESSION['role']) || $_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

/* =========================
   GET TASK
========================= */
if (!isset($_GET['id']) || empty($_GET['id'])) {
    die("No task selected");
}

$id = intval($_GET['id']);

/* GET TASK */
$stmt = $conn->prepare("
    SELECT * FROM tasks 
    WHERE task_id=? 
    AND assigned_by=?
    LIMIT 1
");

$stmt->bind_param("ii", $id, $user_id);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Task not found");
}

$task = $result->fetch_assoc();

/* =========================
   UPDATE TASK
========================= */
if (isset($_POST['update'])) {

    if (!isset($_POST['task_id']) || empty($_POST['task_id'])) {
        die("Invalid Task ID");
    }

    $task_id = intval($_POST['task_id']);

    $title = mysqli_real_escape_string($conn, $_POST['title']);

    $assigned_to = intval($_POST['assigned_to']);

    $due_date = mysqli_real_escape_string($conn, $_POST['due_date']);

    /* KEEP OLD FILE */
    $file_name = $task['task_file'];

    /* NEW FILE */
    if (!empty($_FILES['task_file']['name'])) {

        $file_name = time() . "_" . $_FILES['task_file']['name'];

        move_uploaded_file(
            $_FILES['task_file']['tmp_name'],
            "../uploads/" . $file_name
        );
    }

    /* UPDATE ONLY ONE TASK */
    $update = $conn->prepare("
        UPDATE tasks
        SET
            task_title=?,
            assigned_to=?,
            due_date=?,
            task_file=?
        WHERE task_id=?
        AND assigned_by=?
        LIMIT 1
    ");

    $update->bind_param(
        "sissii",
        $title,
        $assigned_to,
        $due_date,
        $file_name,
        $task_id,
        $user_id
    );

    if ($update->execute()) {

        echo "
        <script>
            alert('Task Updated Successfully');
            window.location='manager_dashboard.php';
        </script>
        ";

        exit();

    } else {

        echo mysqli_error($conn);

    }
}

/* =========================
   GET EMPLOYEES
========================= */
$users = $conn->query("
    SELECT * FROM users 
    WHERE role='employee'
");
?>

<!DOCTYPE html>
<html>

<head>

<title>Edit Task</title>

<?php include "../assets/manager_style.php"; ?>

<style>

.form-container{
    display:flex;
    justify-content:center;
    align-items:center;
    margin-top:40px;
}

.edit-table{
    width:550px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(12px);
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 15px rgba(0,229,255,0.3);
}

.edit-table td{
    padding:12px;
    color:white;
}

.edit-table input,
.edit-table select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:none;
    background:rgba(255,255,255,0.08);
    color:white;
}

.preview-img{
    width:120px;
    height:120px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #00e5ff;
}

.btn{
    width:100%;
}

</style>

</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

<h2 style="color:#00e5ff; text-align:center; font-family:Orbitron;">
    Edit Task
</h2>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<!-- IMPORTANT -->
<input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">

<table class="edit-table">

<tr>
<td><b>Task Title</b></td>

<td>
<input
type="text"
name="title"
value="<?= htmlspecialchars($task['task_title']) ?>"
required>
</td>
</tr>

<tr>
<td><b>Assign To</b></td>

<td>

<select name="assigned_to" required>

<?php while($u = $users->fetch_assoc()){ ?>

<option
value="<?= $u['user_id'] ?>"
<?= ($u['user_id'] == $task['assigned_to']) ? 'selected' : '' ?>
>

<?= htmlspecialchars($u['full_name']) ?>

</option>

<?php } ?>

</select>

</td>
</tr>

<tr>
<td><b>Due Date</b></td>

<td>
<input
type="date"
name="due_date"
value="<?= $task['due_date'] ?>"
required>
</td>
</tr>

<tr>
<td><b>Current File</b></td>

<td>

<?php if (!empty($task['task_file'])) { ?>

<img
src="../uploads/<?= $task['task_file'] ?>"
class="preview-img">

<?php } else { ?>

<span style="color:#aaa;">No File Uploaded</span>

<?php } ?>

</td>
</tr>

<tr>
<td><b>Update File</b></td>

<td>
<input type="file" name="task_file">
</td>
</tr>

<tr>
<td colspan="2">

<button
type="submit"
name="update_task"
class="btn">

Update Task

</button>

</td>
</tr>

</table>

</form>

</div>

</div>

</body>
</html>