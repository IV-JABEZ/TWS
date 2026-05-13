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
$search        = "";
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
$total   = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id'")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='pending'")->fetch_assoc()['c'];
$done    = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='completed'")->fetch_assoc()['c'];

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

$query .= " ORDER BY t.task_id ASC";

$tasks = $conn->query($query);

/* =========================
   LOAD TASK FOR EDIT MODAL
========================= */
$edit_task = null;
$users     = $conn->query("SELECT * FROM users WHERE role='employee'");

if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);

    $res = $conn->query("
        SELECT * FROM tasks
        WHERE task_id='$edit_id'
        AND assigned_by='$user_id'
    ");

    if ($res && $res->num_rows > 0) {
        $edit_task = $res->fetch_assoc();
    }
}

/* =========================
   UPDATE TASK (FROM MODAL)
========================= */
if (isset($_POST['update_task'])) {
    $id    = intval($_POST['task_id']);
    $title = mysqli_real_escape_string($conn, $_POST['title']);
    $user  = intval($_POST['assigned_to']);
    $due   = $_POST['due_date'];

    $file_name = $_POST['old_file'];

    if (!empty($_FILES['task_file']['name'])) {
        $file_name = time() . "_" . $_FILES['task_file']['name'];
        move_uploaded_file($_FILES['task_file']['tmp_name'], "../uploads/" . $file_name);
    }

    $conn->query("
        UPDATE tasks SET
            task_title  = '$title',
            assigned_to = '$user',
            due_date    = '$due',
            task_file   = '$file_name'
        WHERE task_id     = '$id'
        AND   assigned_by = '$user_id'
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
</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

    <h2>Manager Dashboard</h2>

    <!-- SEARCH + FILTER BAR -->
    <div style="display:flex; gap:10px; flex-wrap:wrap; align-items:center; margin-bottom:20px;">

        <form method="GET" style="display:flex; gap:10px; align-items:center;">
            <input
                type="text"
                name="search"
                class="input"
                placeholder="Search task..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter) ?>">
            <button type="submit" class="btn">
                <i class="fa fa-search"></i>
            </button>
        </form>

        <div style="display:flex; gap:10px; flex-wrap:wrap;">
            <a class="filter <?= $status_filter == ''            ? 'active-filter' : '' ?>"
               href="?search=<?= urlencode($search) ?>">All</a>

            <a class="filter <?= $status_filter == 'pending'     ? 'active-filter' : '' ?>"
               href="?status=pending&search=<?= urlencode($search) ?>">Pending</a>

            <a class="filter <?= $status_filter == 'in_progress' ? 'active-filter' : '' ?>"
               href="?status=in_progress&search=<?= urlencode($search) ?>">In Progress</a>

            <a class="filter <?= $status_filter == 'completed'   ? 'active-filter' : '' ?>"
               href="?status=completed&search=<?= urlencode($search) ?>">Completed</a>
        </div>

    </div>

    <!-- TASK TABLE -->
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Task</th>
                <th>Employee</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>File</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            <?php while ($t = $tasks->fetch_assoc()): ?>
            <tr>
                <td><?= $t['task_id'] ?></td>
                <td><?= htmlspecialchars($t['task_title']) ?></td>
                <td><?= htmlspecialchars($t['full_name']) ?></td>
                <td>
                    <span class="status <?= $t['task_status'] ?>">
                        <?= strtoupper(str_replace('_', ' ', $t['task_status'])) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($t['due_date']) ?></td>
                <td>
                    <?php if ($t['task_file']): ?>
                        <img src="../uploads/<?= htmlspecialchars($t['task_file']) ?>" class="preview">
                    <?php else: ?>
                        <span style="color:#aaa; font-size:12px;">—</span>
                    <?php endif; ?>
                </td>
                <td>

                    <!-- EDIT -->
                    <a href="?edit_id=<?= $t['task_id'] ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>"
                       class="icon edit" title="Edit Task">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </a>

                    <!-- DELETE -->
                    <form method="POST" action="delete_task.php" style="display:inline-block; vertical-align:middle;"
                          onsubmit="return confirm('Delete this task?');">
                        <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
                        <button type="submit" class="icon delete"
                                style="border:none; cursor:pointer; padding:0; background:rgba(255,71,87,0.12);"
                                title="Delete Task">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>

                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

<!-- ===================== EDIT MODAL ===================== -->
<?php if ($edit_task): ?>
<div class="modal">
    <div class="modal-content">

        <span class="close"
              onclick="window.location='manager_dashboard.php?search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>'"
              title="Close">&times;</span>

        <h3>Edit Task</h3>

        <form method="POST" enctype="multipart/form-data">

            <input type="hidden" name="task_id"  value="<?= $edit_task['task_id'] ?>">
            <input type="hidden" name="old_file" value="<?= htmlspecialchars($edit_task['task_file']) ?>">

            <label>Task Title</label>
            <input type="text" name="title"
                   value="<?= htmlspecialchars($edit_task['task_title']) ?>"
                   placeholder="Task title" required>

            <label>Assign To</label>
            <select name="assigned_to">
                <?php while ($u = $users->fetch_assoc()): ?>
                <option value="<?= $u['user_id'] ?>"
                    <?= $u['user_id'] == $edit_task['assigned_to'] ? 'selected' : '' ?>>
                    <?= htmlspecialchars($u['full_name']) ?>
                </option>
                <?php endwhile; ?>
            </select>

            <label>Due Date</label>
            <input type="date" name="due_date"
                   value="<?= htmlspecialchars($edit_task['due_date']) ?>">

            <?php if ($edit_task['task_file']): ?>
                <label>Current File</label>
                <img src="../uploads/<?= htmlspecialchars($edit_task['task_file']) ?>"
                     class="preview" style="display:block; margin:6px 0 10px;">
            <?php endif; ?>

            <label>Replace File (optional)</label>
            <input type="file" name="task_file"
                   style="background:none; border:none; padding:4px 0; color:white;">

            <button type="submit" name="update_task" class="btn"
                    style="width:100%; margin-top:16px;">
                <i class="fa fa-save" style="margin-right:6px;"></i> Update Task
            </button>

        </form>

    </div>
</div>
<?php endif; ?>

</body>
</html>