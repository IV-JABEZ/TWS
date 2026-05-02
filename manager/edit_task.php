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

/* GET TASK */
if (!isset($_GET['id'])) {
    echo "No task selected";
    exit();
}

$id = $_GET['id'];

$result = $conn->query("SELECT * FROM tasks WHERE task_id='$id'");

if ($result->num_rows == 0) {
    echo "Task not found";
    exit();
}

$task = $result->fetch_assoc();

/* UPDATE TASK */
if (isset($_POST['update_task'])) {

    $id = $_POST['task_id'];
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $user = $_POST['assigned_to'];
    $due = $_POST['due_date'];

    $file_name = $task['task_file'];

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

/* USERS */
$users = $conn->query("SELECT * FROM users WHERE role='employee'");
?>

<!DOCTYPE html>
<html>
<head>
<title>Edit Task</title>
<?php include "../assets/manager_style.php"; ?>

<style>
/* CENTER FORM */
.form-container{
    display:flex;
    justify-content:center;
    align-items:center;
    margin-top:40px;
}

/* CARD TABLE */
.edit-table{
    width:500px;
    background:rgba(255,255,255,0.06);
    backdrop-filter:blur(12px);
    padding:20px;
    border-radius:15px;
    box-shadow:0 0 25px rgba(0,229,255,0.2);
}

/* TABLE CELLS */
.edit-table td{
    padding:10px;
    color:white;
}

/* INPUTS */
.edit-table input,
.edit-table select{
    width:100%;
    padding:10px;
    border-radius:8px;
    border:none;
    outline:none;
}

/* BUTTON FULL WIDTH */
.edit-table button{
    width:100%;
    padding:12px;
    font-size:16px;
    border-radius:10px;
}

/* IMAGE PREVIEW */
.preview-img{
    width:100px;
    height:100px;
    object-fit:cover;
    border-radius:10px;
    border:1px solid #00e5ff;
}
</style>

</head>

<body>

<div class="content">

<h2 style="color:#00e5ff; text-align:center;">Edit Task</h2>

<div class="form-container">

<form method="POST" enctype="multipart/form-data">

<input type="hidden" name="task_id" value="<?= $task['task_id'] ?>">

<table class="edit-table">

<tr>
    <td><b>Task Title</b></td>
    <td>
        <input type="text" name="title"
        value="<?= htmlspecialchars($task['task_title']) ?>" required>
    </td>
</tr>

<tr>
    <td><b>Assign To</b></td>
    <td>
        <select name="assigned_to" required>
            <?php while($u = $users->fetch_assoc()){ ?>
                <option value="<?= $u['user_id'] ?>"
                    <?= ($u['user_id'] == $task['assigned_to']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['full_name']) ?>
                </option>
            <?php } ?>
        </select>
    </td>
</tr>

<tr>
    <td><b>Due Date</b></td>
    <td>
        <input type="date" name="due_date"
        value="<?= $task['due_date'] ?>" required>
    </td>
</tr>

<tr>
    <td><b>Current File</b></td>
    <td>
        <?php if (!empty($task['task_file'])) { ?>
            <img src="../uploads/<?= $task['task_file'] ?>" class="preview-img">
        <?php } else { ?>
            <span style="color:#aaa;">No File</span>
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
        <button type="submit" name="update_task" class="btn">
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