<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    echo "No task selected";
    exit();
}

$id = intval($_GET['id']);

/* GET TASK */
$result = $conn->query("
    SELECT t.*, u.full_name AS assigned_by_name
    FROM tasks t
    JOIN users u ON t.assigned_by = u.user_id
    WHERE t.task_id='$id'
");

if ($result->num_rows == 0) {
    echo "Task not found";
    exit();
}

$task = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
<title>View Task</title>

<?php include "../assets/employee_style.php"; ?>

<style>
/* PAGE WRAPPER — 1 inch (96px) gap each side */
.view-wrapper {
    margin: 40px 96px 40px 96px;
}

/* CARD */
.view-card {
    background: rgba(255,255,255,0.08);
    backdrop-filter: blur(12px);
    border-radius: 14px;
    box-shadow: 0 0 25px rgba(0,229,255,0.15);
    overflow: hidden;
    width: 100%;
}

/* CARD HEADER */
.view-header {
    background: #00e5ff;
    padding: 16px 28px;
}

.view-header h2 {
    font-family: 'Orbitron', sans-serif;
    color: black;
    margin: 0;
    font-size: 16px;
    letter-spacing: 1px;
}

/* GRID BODY — 2 columns then full-width rows */
.view-body {
    padding: 28px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px 32px;
}

/* FULL WIDTH — spans both columns */
.full {
    grid-column: 1 / -1;
}

/* EACH FIELD */
.field {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.field-label {
    color: #00e5ff;
    font-size: 11px;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.8px;
}

.field-value {
    color: #e0e0e0;
    font-size: 14px;
    line-height: 1.6;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(0,229,255,0.12);
    border-radius: 8px;
    padding: 10px 14px;
    min-height: 40px;
    word-break: break-word;
}

/* STATUS BADGES */
.status {
    display: inline-block;
    padding: 4px 12px;
    border-radius: 6px;
    font-size: 11px;
    font-weight: bold;
}

.pending     { background: #ffb703; color: black; }
.in_progress { background: #00b4d8; color: white; }
.completed   { background: #00e676; color: black; }

/* PRIORITY */
.priority-urgent { color: #ff3b3b; font-weight: bold; }
.priority-high   { color: #ffb703; font-weight: bold; }
.priority-normal { color: #00e5ff; }

/* DESCRIPTION BOX */
.description-box {
    color: #ccc;
    font-size: 13px;
    line-height: 1.8;
    white-space: pre-wrap;
    word-break: break-word;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(0,229,255,0.12);
    border-radius: 8px;
    padding: 14px 16px;
    min-height: 80px;
    width: 100%;
    box-sizing: border-box;
}

/* FILE IMAGE */
.task-img {
    width: 100%;
    max-width: 100%;
    border-radius: 8px;
    margin-top: 6px;
    display: block;
    border: 1px solid rgba(0,229,255,0.2);
    transition: 0.3s;
    cursor: pointer;
}

.task-img:hover {
    transform: scale(1.01);
    box-shadow: 0 0 14px rgba(0,229,255,0.35);
}

/* BACK BUTTON */
.back-btn {
    display: inline-block;
    margin-top: 20px;
    padding: 10px 22px;
    background: #00e5ff;
    color: black;
    border-radius: 8px;
    font-weight: bold;
    text-decoration: none;
    font-size: 13px;
    transition: 0.2s;
}

.back-btn:hover {
    background: #00bcd4;
}
</style>

</head>
<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">
<div class="view-wrapper">

    <div class="view-card">

        <!-- HEADER -->
        <div class="view-header">
            <h2>&#128203; Task Details</h2>
        </div>

        <!-- GRID BODY -->
        <div class="view-body">

            <!-- ROW 1: Task Title | Assigned By -->
            <div class="field">
                <span class="field-label">Task Title</span>
                <div class="field-value"><?= htmlspecialchars($task['task_title']) ?></div>
            </div>

            <div class="field">
                <span class="field-label">Assigned By</span>
                <div class="field-value"><?= htmlspecialchars($task['assigned_by_name']) ?></div>
            </div>

            <!-- ROW 2: Status | Priority -->
            <div class="field">
                <span class="field-label">Status</span>
                <div class="field-value">
                    <span class="status <?= $task['task_status'] ?>">
                        <?= strtoupper(str_replace('_', ' ', $task['task_status'])) ?>
                    </span>
                </div>
            </div>

            <div class="field">
                <span class="field-label">Priority</span>
                <div class="field-value">
                    <span class="priority-<?= $task['priority'] ?>">
                        <?= strtoupper($task['priority']) ?>
                    </span>
                </div>
            </div>

            <!-- ROW 3: Due Date (half width) -->
            <div class="field">
                <span class="field-label">Due Date</span>
                <div class="field-value"><?= htmlspecialchars($task['due_date']) ?></div>
            </div>

            <!-- SPACER -->
            <div></div>

            <!-- ROW 4: Description — full width -->
            <div class="field full">
                <span class="field-label">Description</span>
                <div class="description-box">
                    <?= !empty($task['task_description'])
                        ? nl2br(htmlspecialchars($task['task_description']))
                        : '<span style="color:#aaa;">No description provided.</span>'
                    ?>
                </div>
            </div>

            <!-- ROW 5: Attachment — full width -->
            <div class="field full">
                <span class="field-label">Attachment</span>
                <?php if (!empty($task['task_file'])): ?>
                    <a href="../uploads/<?= htmlspecialchars($task['task_file']) ?>" target="_blank">
                        <img class="task-img"
                             src="../uploads/<?= htmlspecialchars($task['task_file']) ?>"
                             alt="Task attachment">
                    </a>
                <?php else: ?>
                    <div class="field-value" style="color:#aaa;">No file attached.</div>
                <?php endif; ?>
            </div>

        </div>
        <!-- END GRID BODY -->

    </div>
    <!-- END CARD -->

    <!-- BACK BUTTON -->
    <a href="employee_dashboard.php" class="back-btn">
        &#8592; Back to Dashboard
    </a>

</div>
</div>

</body>
</html>