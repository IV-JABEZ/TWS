<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

$id = (int) $_SESSION['user_id'];

/* =========================
   DELETE TASK
========================= */
if (isset($_POST['delete_task'])) {
    $task_id = (int) $_POST['task_id'];

    // Prepared statement — prevents SQL injection and ensures only
    // this employee's task is deleted (never another user's)
    $stmt = $conn->prepare("DELETE FROM tasks WHERE task_id = ? AND assigned_to = ?");
    $stmt->bind_param("ii", $task_id, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: employee_dashboard.php");
    exit();
}

/* =========================
   SEARCH + FILTER
========================= */
$search          = "";
$status_filter   = "";
$priority_filter = "";

// FIX: escape ALL three GET params, not just search
if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);
}

if (isset($_GET['status'])) {
    $status_filter = mysqli_real_escape_string($conn, $_GET['status']);
}

if (isset($_GET['priority'])) {
    $priority_filter = mysqli_real_escape_string($conn, $_GET['priority']);
}

/* =========================
   COUNTS
========================= */
$total   = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id")->fetch_assoc()['c'];
$pending = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='pending'")->fetch_assoc()['c'];
$done    = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='completed'")->fetch_assoc()['c'];

/* =========================
   QUERY FUNCTION
   FIX: all values already escaped before being passed in,
   so interpolation here is safe — but kept consistent
========================= */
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
    <title>Employee Dashboard</title>
    <?php include "../assets/employee_style.php"; ?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ---- FILTER BAR ---- */
        .filter-bar {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
            margin-bottom: 20px;
            align-items: center;
        }

        /* ---- SECTION TITLES ---- */
        .section-title {
            color: #00e5ff;
            margin: 24px 0 10px;
            font-family: 'Orbitron', sans-serif;
            font-size: 13px;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        /* ---- STATUS BADGES ---- */
        .badge {
            display: inline-block;
            padding: 4px 10px;
            border-radius: 6px;
            font-size: 11px;
            font-weight: bold;
        }

        .badge.pending     { background: #ffb703; color: black; }
        .badge.in_progress { background: #00b4d8; color: white; }
        .badge.completed   { background: #00e676; color: black; }

        /* ---- ACTION ICONS ---- */
        .action-wrap {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .icon-btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 30px;
            height: 30px;
            border-radius: 6px;
            font-size: 14px;
            text-decoration: none;
            transition: 0.2s;
            border: none;
            cursor: pointer;
        }

        .icon-btn.view {
            background: rgba(0,229,255,0.12);
            color: #00e5ff;
        }

        .icon-btn.view:hover {
            background: rgba(0,229,255,0.28);
            transform: scale(1.1);
        }

        .icon-btn.delete {
            background: rgba(255,71,87,0.12);
            color: #ff4757;
        }

        .icon-btn.delete:hover {
            background: rgba(255,71,87,0.28);
            transform: scale(1.1);
        }

        /* Action column centered */
        table th:last-child,
        table td:last-child {
            text-align: center;
            width: 14%;
        }
    </style>
</head>

<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

    <h2>Employee Dashboard</h2>

    <!-- FILTERS -->
    <div class="filter-bar">

        <form method="GET" style="display:flex; gap:10px; align-items:center;">
            <input
                type="text"
                name="search"
                class="input"
                placeholder="Search task title..."
                value="<?= htmlspecialchars($search) ?>"
            >
            <input type="hidden" name="status"   value="<?= htmlspecialchars($status_filter) ?>">
            <input type="hidden" name="priority" value="<?= htmlspecialchars($priority_filter) ?>">
            <button type="submit" class="input">Search</button>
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

    <!-- ==================== URGENT TASKS ==================== -->
    <h3 class="section-title">Urgent Tasks</h3>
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
            <?php while ($t = $urgentTasks->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($t['task_title']) ?></td>
                <td><?= htmlspecialchars($t['full_name']) ?></td>
                <td>
                    <span class="badge <?= $t['task_status'] ?>">
                        <?= strtoupper(str_replace('_', ' ', $t['task_status'])) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($t['due_date']) ?></td>
                <td>
                    <div class="action-wrap">
                        <a class="icon-btn view" href="view_task.php?id=<?= $t['task_id'] ?>" title="View Task">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this task?');">
                            <input type="hidden" name="task_id" value="<?= (int) $t['task_id'] ?>">
                            <button type="submit" name="delete_task" class="icon-btn delete" title="Delete Task">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- ==================== HIGH PRIORITY TASKS ==================== -->
    <h3 class="section-title">High Priority Tasks</h3>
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
            <?php while ($t = $highTasks->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($t['task_title']) ?></td>
                <td><?= htmlspecialchars($t['full_name']) ?></td>
                <td>
                    <span class="badge <?= $t['task_status'] ?>">
                        <?= strtoupper(str_replace('_', ' ', $t['task_status'])) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($t['due_date']) ?></td>
                <td>
                    <div class="action-wrap">
                        <a class="icon-btn view" href="view_task.php?id=<?= $t['task_id'] ?>" title="View Task">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this task?');">
                            <input type="hidden" name="task_id" value="<?= (int) $t['task_id'] ?>">
                            <button type="submit" name="delete_task" class="icon-btn delete" title="Delete Task">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

    <!-- ==================== NORMAL TASKS ==================== -->
    <h3 class="section-title">Normal Tasks</h3>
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
            <?php while ($t = $normalTasks->fetch_assoc()): ?>
            <tr>
                <td><?= htmlspecialchars($t['task_title']) ?></td>
                <td><?= htmlspecialchars($t['full_name']) ?></td>
                <td>
                    <span class="badge <?= $t['task_status'] ?>">
                        <?= strtoupper(str_replace('_', ' ', $t['task_status'])) ?>
                    </span>
                </td>
                <td><?= htmlspecialchars($t['due_date']) ?></td>
                <td>
                    <div class="action-wrap">
                        <a class="icon-btn view" href="view_task.php?id=<?= $t['task_id'] ?>" title="View Task">
                            <i class="fa-solid fa-eye"></i>
                        </a>
                        <form method="POST" style="display:inline;"
                              onsubmit="return confirm('Delete this task?');">
                            <input type="hidden" name="task_id" value="<?= (int) $t['task_id'] ?>">
                            <button type="submit" name="delete_task" class="icon-btn delete" title="Delete Task">
                                <i class="fa-solid fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endwhile; ?>
        </tbody>
    </table>

</div>

</body>
</html>