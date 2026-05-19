<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

if (!isset($_GET['id'])) {
    header("Location: employee_dashboard.php");
    exit();
}

$task_id     = (int) $_GET['id'];
$employee_id = (int) $_SESSION['user_id'];

$result = $conn->query("
    SELECT t.*, u.full_name AS assigned_by_name
    FROM tasks t
    JOIN users u ON t.assigned_by = u.user_id
    WHERE t.task_id = '$task_id'
    AND   t.assigned_to = '$employee_id'
");

if ($result->num_rows == 0) {
    header("Location: employee_dashboard.php");
    exit();
}

$task = $result->fetch_assoc();

$file_ext   = !empty($task['task_file'])
    ? strtolower(pathinfo($task['task_file'], PATHINFO_EXTENSION))
    : "";
$is_image   = in_array($file_ext, ['jpg','jpeg','png','gif','webp']);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Task</title>
<?php include "../assets/employee_style.php"; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
.content { padding: 35px; }

/* BACK BUTTON */
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: rgba(0,229,255,0.1);
    border: 1px solid #00e5ff;
    color: #00e5ff;
    padding: 9px 16px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 14px;
    margin-bottom: 25px;
    transition: all 0.2s;
}

.back-btn:hover {
    background: #00e5ff;
    color: black;
}

/* GRID */
.view-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
    max-width: 900px;
}

@media (max-width: 768px) {
    .view-grid { grid-template-columns: 1fr; }
}

.card {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(0,229,255,0.12);
    padding: 24px;
    border-radius: 14px;
}

.card-full { grid-column: 1 / -1; }

.card-title {
    font-size: 11px;
    color: #00e5ff;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 16px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(0,229,255,0.15);
    font-family: Orbitron;
    display: flex;
    align-items: center;
    gap: 8px;
}

/* DETAIL ROWS */
.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 9px 0;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    gap: 10px;
}

.detail-row:last-child { border-bottom: none; }

.detail-label {
    color: #666;
    font-size: 12px;
    min-width: 110px;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.detail-value {
    color: #e0e0e0;
    font-size: 13px;
    text-align: right;
    flex: 1;
}

/* PRIORITY BADGES */
.priority-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.priority-urgent {
    background: rgba(255,59,59,0.15);
    border: 1px solid rgba(255,59,59,0.4);
    color: #ff3b3b;
}

.priority-high {
    background: rgba(255,183,3,0.15);
    border: 1px solid rgba(255,183,3,0.4);
    color: #ffb703;
}

.priority-normal {
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.3);
    color: #00e5ff;
}

/* ASSIGNED BY HEADER */
.manager-header {
    display: flex;
    align-items: center;
    gap: 12px;
    margin-bottom: 6px;
}

.manager-avatar {
    width: 42px;
    height: 42px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 16px;
    font-weight: bold;
    color: black;
}

.manager-name {
    font-size: 15px;
    font-weight: 600;
    color: white;
}

/* DESCRIPTION */
.description-box {
    background: rgba(255,255,255,0.03);
    border: 1px solid rgba(255,255,255,0.08);
    border-radius: 10px;
    padding: 14px 16px;
    color: #ccc;
    font-size: 13px;
    line-height: 1.8;
    white-space: pre-wrap;
    min-height: 80px;
}

/* FILE */
.file-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
}

.file-preview img {
    width: 100%;
    max-width: 360px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.2);
    object-fit: cover;
    transition: 0.2s;
}

.file-preview img:hover {
    transform: scale(1.01);
    box-shadow: 0 0 20px rgba(0,229,255,0.2);
}

.download-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    background: #00e5ff;
    color: black;
    padding: 9px 18px;
    border-radius: 8px;
    text-decoration: none;
    font-weight: bold;
    font-size: 13px;
    transition: background 0.2s;
}

.download-btn:hover { background: #00bcd4; }

.no-file {
    color: #444;
    font-size: 14px;
    text-align: center;
    padding: 20px 0;
}
</style>
</head>
<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

    <h2>
        <i class="fa-solid fa-file-lines" style="font-size:18px; margin-right:8px;"></i>
        Task Details
    </h2>

    <a class="back-btn" href="employee_dashboard.php">
        <i class="fa-solid fa-chevron-left"></i> Back to Dashboard
    </a>

    <div class="view-grid">

        <!-- TASK INFO -->
        <div class="card">
            <div class="card-title">
                <i class="fa-solid fa-clipboard-list"></i> Task Information
            </div>

            <div class="detail-row">
                <span class="detail-label">Title</span>
                <span class="detail-value" style="font-weight:600; color:white;">
                    <?= htmlspecialchars($task['task_title']) ?>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                    <span class="badge <?= $task['task_status'] ?>">
                        <?= strtoupper(str_replace('_',' ',$task['task_status'])) ?>
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Priority</span>
                <span class="detail-value">
                    <span class="priority-badge priority-<?= $task['priority'] ?>">
                        <?php
                            $icons = ['urgent'=>'fa-fire','high'=>'fa-triangle-exclamation','normal'=>'fa-circle-dot'];
                        ?>
                        <i class="fa-solid <?= $icons[$task['priority']] ?>"></i>
                        <?= strtoupper($task['priority']) ?>
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Due Date</span>
                <span class="detail-value">
                    <?php
                        $due   = new DateTime($task['due_date']);
                        $today = new DateTime();
                        $diff  = $today->diff($due);
                        $past  = $today > $due;

                        if ($past && $task['task_status'] != 'completed') {
                            echo "<span style='color:#ff5252;'>⚠ " . $due->format('M d, Y') . " (Overdue)</span>";
                        } elseif (!$past && $diff->days <= 3) {
                            echo "<span style='color:#ffb703;'>⏰ " . $due->format('M d, Y') . " (Due Soon)</span>";
                        } else {
                            echo "<span style='color:#00e676;'>" . $due->format('M d, Y') . "</span>";
                        }
                    ?>
                </span>
            </div>

        </div>

        <!-- ASSIGNED BY -->
        <div class="card">
            <div class="card-title">
                <i class="fa-solid fa-user-tie"></i> Assigned By
            </div>

            <div class="manager-header">
                <div class="manager-avatar">
                    <?= strtoupper(substr($task['assigned_by_name'], 0, 1)) ?>
                </div>
                <div>
                    <div class="manager-name">
                        <?= htmlspecialchars($task['assigned_by_name']) ?>
                    </div>
                    <div style="color:rgba(0,229,255,0.5); font-size:12px;">
                        Manager
                    </div>
                </div>
            </div>
        </div>

        <!-- DESCRIPTION -->
        <div class="card card-full">
            <div class="card-title">
                <i class="fa-solid fa-align-left"></i> Description
            </div>
            <div class="description-box">
                <?php if (!empty($task['task_description'])): ?>
                    <?= nl2br(htmlspecialchars($task['task_description'])) ?>
                <?php else: ?>
                    <span style="color:#444;">No description provided.</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- ATTACHMENT -->
        <div class="card card-full">
            <div class="card-title">
                <i class="fa-solid fa-paperclip"></i> Attachment
            </div>

            <?php if (!empty($task['task_file'])): ?>
                <div class="file-preview">
                    <?php if ($is_image): ?>
                        <img src="../uploads/<?= htmlspecialchars($task['task_file']) ?>"
                             alt="Task attachment">
                    <?php else: ?>
                        <i class="fa-solid fa-file" style="font-size:48px; color:rgba(0,229,255,0.3);"></i>
                        <span style="color:#aaa; font-size:13px;">
                            <?= htmlspecialchars($task['task_file']) ?>
                        </span>
                    <?php endif; ?>
                    <a class="download-btn"
                       href="../uploads/<?= htmlspecialchars($task['task_file']) ?>"
                       target="_blank" download>
                        <i class="fa-solid fa-download"></i> Download File
                    </a>
                </div>
            <?php else: ?>
                <div class="no-file">
                    <i class="fa-solid fa-file-circle-xmark"
                       style="font-size:36px; display:block; margin-bottom:8px;"></i>
                    No file attached.
                </div>
            <?php endif; ?>
        </div>

    </div>

</div>
</body>
</html>