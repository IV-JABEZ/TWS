<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

$users = $conn->query("SELECT * FROM users WHERE role='employee'");

if (isset($_POST['assign'])) {

    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    $due = mysqli_real_escape_string($conn, $_POST['due']);
    $priority = mysqli_real_escape_string($conn, $_POST['priority']);

    $fileName = "";

    /* FILE UPLOAD */
    if (!empty($_FILES['file']['name'])) {
        $fileName = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/" . $fileName);
    }

    $assigned_by = $_SESSION['user_id'];

    $sql = "
        INSERT INTO tasks (
            task_title,
            task_description,
            assigned_to,
            assigned_by,
            due_date,
            task_file,
            priority
        )
        VALUES (
            '$title',
            '$description',
            '$assigned_to',
            '$assigned_by',
            '$due',
            '$fileName',
            '$priority'
        )
    ";

    if ($conn->query($sql)) {
        echo "<script>
            alert('Task Assigned Successfully!');
            window.location.href='assign_task.php';
        </script>";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Task</title>

<?php include "../assets/manager_style.php"; ?>

<style>

/* CENTER CONTENT AREA */
.content{
    display:flex;
    justify-content:center;
    align-items:center;
    min-height:80vh;
}

/* FORM WRAPPER */
.form-wrapper{
    max-width:700px;
    width:100%;
    margin:auto;
}

/* GRID */
.form-grid{
    display:grid;
    grid-template-columns:1fr 1fr;
    gap:18px;
}

/* FULL WIDTH */
.full{
    grid-column:1 / -1;
}

/* LABEL */
label{
    display:block;
    margin-bottom:8px;
    color:#aaa;
    font-size:13px;
}

/* INPUTS */
input,  textarea{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid rgba(0,229,255,0.2);
    background:rgba(255,255,255,0.08);
    color:white;
    outline:none;
    font-size:14px;
}
select{
    width:100%;
    padding:12px;
    border-radius:10px;
    border:1px solid rgba(0,229,255,0.2);
    background:rgba(255,255,255,0.08);
    color:black;
    outline:none;
    font-size:14px;
}

/* FOCUS */
input:focus, select:focus, textarea:focus{
    border:1px solid #00e5ff;
    box-shadow:0 0 10px rgba(0,229,255,0.3);
}

/* TEXTAREA */
textarea{
    height:110px;
    resize:none;
}

/* BUTTON */
button{
    width:100%;
    padding:14px;
    border:none;
    border-radius:10px;
    background:#00e5ff;
    font-weight:bold;
    cursor:pointer;
    font-size:15px;
}

button:hover{
    background:#00bcd4;
}

.section-title{
    font-family:'Orbitron';
    color:#00e5ff;
    margin-bottom:20px;
}

</style>
</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

    <div class="card form-wrapper">

        <h2 class="section-title">Assign Task</h2>

        <form method="POST" enctype="multipart/form-data">

            <div class="form-grid">

                <!-- TASK TITLE -->
                <div class="full">
                    <label>Task Title</label>
                    <input type="text" name="title" placeholder="Enter task title" required>
                </div>

                <!-- ASSIGN TO -->
                <div>
                    <label>Assign To</label>
                    <select name="assigned_to" required>
                        <option value="">Select Employee</option>
                        <?php while($u = $users->fetch_assoc()) { ?>
                            <option value="<?= $u['user_id'] ?>">
                                <?= htmlspecialchars($u['full_name']) ?>
                            </option>
                        <?php } ?>
                    </select>
                </div>

                <!-- DUE DATE -->
                <div>
                    <label>Due Date</label>
                    <input type="date" name="due" required>
                </div>

                <!-- PRIORITY -->
                <div>
                    <label>Priority</label>
                    <select name="priority" required>
                        <option value="normal">Normal</option>
                        <option value="high">High</option>
                        <option value="urgent">Urgent</option>
                    </select>
                </div>

                <!-- DESCRIPTION -->
                <div class="full">
                    <label>Task Description</label>
                    <textarea name="description" placeholder="Write task details..." required></textarea>
                </div>

                <!-- FILE -->
                <div class="full">
                    <label>Attachment (Image/File)</label>
                    <input type="file" name="file">
                </div>

                <!-- BUTTON -->
                <div class="full">
                    <button type="submit" name="assign">
                        Assign Task
                    </button>
                </div>

            </div>

        </form>

    </div>

</div>

</body>
</html>