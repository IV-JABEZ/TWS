<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

$id = (int) $_SESSION['user_id'];

/* DELETE TASK */
if (isset($_POST['delete_task'])) {
    $task_id = (int) $_POST['task_id'];
    $stmt = $conn->prepare("DELETE FROM tasks WHERE task_id = ? AND assigned_to = ?");
    $stmt->bind_param("ii", $task_id, $id);
    $stmt->execute();
    $stmt->close();
    header("Location: employee_dashboard.php");
    exit();
}

/* SEARCH + FILTER */
$search          = isset($_GET['search'])   ? mysqli_real_escape_string($conn, $_GET['search'])   : "";
$status_filter   = isset($_GET['status'])   ? mysqli_real_escape_string($conn, $_GET['status'])   : "";
$priority_filter = isset($_GET['priority']) ? mysqli_real_escape_string($conn, $_GET['priority']) : "";

/* COUNTS */
$total       = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id")->fetch_assoc()['c'];
$pending     = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='pending'")->fetch_assoc()['c'];
$in_progress = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='in_progress'")->fetch_assoc()['c'];
$done        = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='completed'")->fetch_assoc()['c'];

/* QUERY FUNCTION */
function getTasks($conn, $id, $status_filter, $search, $priority) {
    $sql = "
        SELECT t.*, u.full_name
        FROM tasks t
        JOIN users u ON t.assigned_by = u.user_id
        WHERE t.assigned_to='$id'
    ";
    if (!empty($status_filter)) $sql .= " AND t.task_status='$status_filter'";
    if (!empty($search))        $sql .= " AND t.task_title LIKE '%$search%'";
    if (!empty($priority))      $sql .= " AND t.priority='$priority'";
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
    <title>Employee Dashboard</title>
    <?php include "../assets/employee_style.php"; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

    <!-- PAGE HEADER -->
    <div style="display:flex; align-items:center; justify-content:space-between;
                margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <h2 style="margin:0;">
            <i class="fa-solid fa-gauge-high" style="font-size:18px; margin-right:8px;"></i>
            My Dashboard
        </h2>
        <span style="background:rgba(0,229,255,0.08); border:1px solid rgba(0,229,255,0.2);
                     color:#00e5ff; padding:6px 14px; border-radius:20px;
                     font-size:12px; font-weight:600;">
            <?= $total ?> Task<?= $total != 1 ? 's' : '' ?> Assigned
        </span>
    </div>

    <!-- STAT CARDS — now includes completed -->
    <div class="cards" style="grid-template-columns: repeat(4, 1fr);">
        <div class="card">
            <h3><?= $total ?></h3>
            <p><i class="fa-solid fa-layer-group" style="margin-right:5px; opacity:0.5;"></i>All Tasks</p>
        </div>
        <div class="card">
            <h3 style="color:#ffb703;"><?= $pending ?></h3>
            <p><i class="fa-solid fa-clock" style="margin-right:5px; opacity:0.5;"></i>Pending</p>
        </div>
        <div class="card">
            <h3 style="color:#00b4d8;"><?= $in_progress ?></h3>
            <p><i class="fa-solid fa-spinner" style="margin-right:5px; opacity:0.5;"></i>In Progress</p>
        </div>
        <div class="card">
            <h3 style="color:#00e676;"><?= $done ?></h3>
            <p><i class="fa-solid fa-circle-check" style="margin-right:5px; opacity:0.5;"></i>Completed</p>
        </div>
    </div>

    <!-- FILTER BAR -->
    <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:24px;">
        <form method="GET" style="display:flex; gap:8px; align-items:center;">
            <input type="text" name="search" class="input"
                   placeholder="Search task title..."
                   value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="status"   value="<?= htmlspecialchars($status_filter) ?>">
            <input type="hidden" name="priority" value="<?= htmlspecialchars($priority_filter) ?>">
            <button type="submit" class="btn" style="padding:10px 14px;">
                <i class="fa fa-search"></i>
            </button>
        </form>

        <div style="display:flex; gap:8px; flex-wrap:wrap;">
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

    <?php
    function renderTable($tasks, $icon, $color, $label) {
        $count = $tasks->num_rows;
    ?>

    <h3 class="section-title" style="color:<?= $color ?>;">
        <i class="<?= $icon ?>" style="color:<?= $color ?>;"></i>
        <?= $label ?>
        <span style="background:rgba(255,255,255,0.05); border:1px solid rgba(255,255,255,0.1);
                     color:#aaa; padding:2px 10px; border-radius:20px; font-size:11px;
                     font-family:Inter; font-weight:600; letter-spacing:0; text-transform:none;">
            <?= $count ?> task<?= $count != 1 ? 's' : '' ?>
        </span>
    </h3>

    <div class="table-wrapper">
    <table>
        <thead>
            <tr>
                <th>Task</th>
                <th>Assigned By</th>
                <th>Status</th>
                <th>Due Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($count > 0): ?>
        <?php while ($t = $tasks->fetch_assoc()): ?>
        <tr>
            <td>
                <span style="font-weight:500; color:white;">
                    <?= htmlspecialchars($t['task_title']) ?>
                </span>
            </td>

            <td>
                <div style="display:flex; align-items:center; gap:8px;">
                    <div style="width:26px; height:26px; border-radius:50%;
                                background:linear-gradient(135deg,#00e5ff,#0072ff);
                                display:flex; align-items:center; justify-content:center;
                                font-size:11px; font-weight:bold; color:black; flex-shrink:0;">
                        <?= strtoupper(substr($t['full_name'], 0, 1)) ?>
                    </div>
                    <span><?= htmlspecialchars($t['full_name']) ?></span>
                </div>
            </td>

            <td>
                <span class="badge <?= $t['task_status'] ?>">
                    <?= strtoupper(str_replace('_', ' ', $t['task_status'])) ?>
                </span>
            </td>

            <td>
                <?php
                    $due   = new DateTime($t['due_date']);
                    $today = new DateTime();
                    $diff  = $today->diff($due);
                    $past  = $today > $due;

                    if ($past && $t['task_status'] != 'completed') {
                        echo "<span style='color:#ff5252; font-size:12px;'>⚠ " . $due->format('M d, Y') . "</span>";
                    } elseif (!$past && $diff->days <= 3) {
                        echo "<span style='color:#ffb703; font-size:12px;'>⏰ " . $due->format('M d, Y') . "</span>";
                    } else {
                        echo "<span style='color:#aaa; font-size:12px;'>" . $due->format('M d, Y') . "</span>";
                    }
                ?>
            </td>

            <!-- ACTION: view links to view_task.php -->
            <td>
                <div style="display:flex; align-items:center; justify-content:center; gap:6px;">
                    <a class="icon-btn view"
                       href="view_task.php?id=<?= $t['task_id'] ?>"
                       title="View Task">
                        <i class="fa-solid fa-eye"></i>
                    </a>
                    <form method="POST" style="display:inline;"
                          onsubmit="return confirm('Delete this task?');">
                        <input type="hidden" name="task_id" value="<?= (int)$t['task_id'] ?>">
                        <button type="submit" name="delete_task"
                                class="icon-btn delete" title="Delete">
                            <i class="fa-solid fa-trash"></i>
                        </button>
                    </form>
                </div>
            </td>
        </tr>
        <?php endwhile; ?>
        <?php else: ?>
        <tr>
            <td colspan="5">
                <div style="text-align:center; padding:30px; color:#444;">
                    <i class="fa-solid fa-inbox"
                       style="font-size:30px; display:block; margin-bottom:8px;"></i>
                    No <?= strtolower($label) ?> found
                </div>
            </td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>

    <?php } ?>

    <?php renderTable($urgentTasks, 'fa-solid fa-fire',                 '#ff4757', 'Urgent Tasks'); ?>
    <?php renderTable($highTasks,   'fa-solid fa-triangle-exclamation', '#ffb703', 'High Priority Tasks'); ?>
    <?php renderTable($normalTasks, 'fa-solid fa-circle-dot',           '#00e5ff', 'Normal Tasks'); ?>

</div>
</body>
</html>