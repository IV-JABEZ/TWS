<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

// GET TASK ID
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: track_progress.php");
    exit();
}

$task_id = (int) $_GET['id'];
$user_id = $_SESSION['user_id'];

// FETCH TASK DETAILS
$query = "
    SELECT 
        t.task_id,
        t.task_title,
        t.task_description,
        t.task_status,
        t.task_file,
        t.due_date,
        t.created_at,
        u.full_name AS employee_name,
        u.email AS employee_email,
        u.specialization AS employee_specialization
    FROM tasks t
    JOIN users u ON t.assigned_to = u.user_id
    WHERE t.task_id = '$task_id'
    AND t.assigned_by = '$user_id'
";

$result = $conn->query($query);

if ($result->num_rows == 0) {
    header("Location: track_progress.php");
    exit();
}

$t = $result->fetch_assoc();

// FILE EXTENSION CHECK
$file_ext = !empty($t['task_file']) ? strtolower(pathinfo($t['task_file'], PATHINFO_EXTENSION)) : "";
$image_types = ['jpg', 'jpeg', 'png', 'gif', 'webp'];
$is_image = in_array($file_ext, $image_types);
?>

<!DOCTYPE html>
<html>
<head>
<title>View Task</title>
<?php include "../assets/manager_style.php"; ?>

<style>
/* PAGE */
.content { padding: 30px; }

h2 {
    font-family: Orbitron;
    color: #00e5ff;
    margin-bottom: 25px;
}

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

/* CARD GRID */
.view-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 20px;
}

@media (max-width: 768px) {
    .view-grid { grid-template-columns: 1fr; }
}

/* CARD */
.card {
    background: rgba(255,255,255,0.06);
    padding: 25px;
    border-radius: 14px;
    border: 1px solid rgba(0,229,255,0.1);
}

.card-full {
    grid-column: 1 / -1;
}

.card-title {
    font-size: 12px;
    color: #00e5ff;
    text-transform: uppercase;
    letter-spacing: 1px;
    margin-bottom: 15px;
    padding-bottom: 8px;
    border-bottom: 1px solid rgba(0,229,255,0.2);
    font-family: Orbitron;
}

/* DETAIL ROWS */
.detail-row {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    padding: 10px 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    gap: 10px;
}

.detail-row:last-child {
    border-bottom: none;
}

.detail-label {
    color: #aaa;
    font-size: 13px;
    min-width: 130px;
}

.detail-value {
    color: white;
    font-size: 14px;
    text-align: right;
    flex: 1;
}

/* STATUS BADGES */
.status {
    padding: 5px 12px;
    border-radius: 6px;
    font-size: 12px;
    font-weight: bold;
}

.pending    { background: #ffb703; color: black; }
.in_progress { background: #00b4d8; color: white; }
.completed  { background: #00e676; color: black; }

/* DUE DATE COLOR */
.due-overdue { color: #ff5252; font-weight: bold; }
.due-soon    { color: #ffb703; font-weight: bold; }
.due-ok      { color: #00e676; }

/* DESCRIPTION BOX */
.description-box {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(255,255,255,0.1);
    border-radius: 10px;
    padding: 15px;
    color: #ddd;
    font-size: 14px;
    line-height: 1.7;
    white-space: pre-wrap;
    min-height: 80px;
}

/* FILE PREVIEW */
.file-preview {
    display: flex;
    flex-direction: column;
    align-items: center;
    gap: 14px;
}

.file-preview img {
    width: 100%;
    max-width: 320px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.2);
    object-fit: cover;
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

.download-btn:hover {
    background: #00bcd4;
}

.no-file {
    color: #aaa;
    font-size: 14px;
    text-align: center;
    padding: 20px 0;
}

/* AVATAR CIRCLE */
.avatar {
    width: 52px;
    height: 52px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 20px;
    font-weight: bold;
    color: black;
    flex-shrink: 0;
}

.employee-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 15px;
}

.employee-name-big {
    font-size: 16px;
    font-weight: bold;
    color: white;
}

.employee-sub {
    font-size: 12px;
    color: #aaa;
    margin-top: 2px;
}
</style>
</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

    <h2>Task Details</h2>

    <!-- BACK BUTTON -->
    <a class="back-btn" href="manager_track_progress.php">
        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
             viewBox="0 0 24 24" fill="none" stroke="currentColor"
             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <polyline points="15 18 9 12 15 6"/>
        </svg>
        Back to Track Progress
    </a>

    <div class="view-grid">

        <!-- TASK INFO -->
        <div class="card">
            <div class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                     viewBox="0 0 24 24" fill="none" stroke="#00e5ff"
                     stroke-width="2" style="margin-right:6px; vertical-align:middle;">
                    <rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/>
                    <line x1="9" y1="21" x2="9" y2="9"/>
                </svg>
                Task Information
            </div>

            <div class="detail-row">
                <span class="detail-label">Task Title</span>
                <span class="detail-value"><?= htmlspecialchars($t['task_title']) ?></span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value">
                    <span class="status <?= $t['task_status'] ?>">
                        <?= strtoupper($t['task_status']) ?>
                    </span>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Due Date</span>
                <span class="detail-value">
                    <?php
                        $due     = new DateTime($t['due_date']);
                        $today   = new DateTime();
                        $diff    = $today->diff($due);
                        $is_past = $today > $due;

                        if ($is_past && $t['task_status'] != 'completed') {
                            echo "<span class='due-overdue'>" . $due->format('M d, Y') . " (Overdue)</span>";
                        } elseif (!$is_past && $diff->days <= 3) {
                            echo "<span class='due-soon'>" . $due->format('M d, Y') . " (Due Soon)</span>";
                        } else {
                            echo "<span class='due-ok'>" . $due->format('M d, Y') . "</span>";
                        }
                    ?>
                </span>
            </div>

            <div class="detail-row">
                <span class="detail-label">Date Assigned</span>
                <span class="detail-value">
                    <?= date('M d, Y', strtotime($t['created_at'])) ?>
                </span>
            </div>

        </div>

        <!-- EMPLOYEE INFO -->
        <div class="card">
            <div class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                     viewBox="0 0 24 24" fill="none" stroke="#00e5ff"
                     stroke-width="2" style="margin-right:6px; vertical-align:middle;">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/>
                    <circle cx="12" cy="7" r="4"/>
                </svg>
                Assigned Employee
            </div>

            <div class="employee-header">
                <div class="avatar">
                    <?= strtoupper(substr($t['employee_name'], 0, 1)) ?>
                </div>
                <div>
                    <div class="employee-name-big"><?= htmlspecialchars($t['employee_name']) ?></div>
                    <div class="employee-sub"><?= htmlspecialchars($t['employee_email']) ?></div>
                </div>
            </div>

            <div class="detail-row">
                <span class="detail-label">Specialization</span>
                <span class="detail-value">
                    <?= !empty($t['employee_specialization'])
                        ? htmlspecialchars($t['employee_specialization'])
                        : '<span style="color:#aaa;">N/A</span>' ?>
                </span>
            </div>

        </div>

        <!-- EMPLOYEE UPDATE / MESSAGE -->
        <div class="card card-full">
            <div class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                     viewBox="0 0 24 24" fill="none" stroke="#00e5ff"
                     stroke-width="2" style="margin-right:6px; vertical-align:middle;">
                    <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>
                </svg>
                Employee Update / Message
            </div>

            <div class="description-box">
                <?php if (!empty($t['task_description'])): ?>
                    <?= nl2br(htmlspecialchars($t['task_description'])) ?>
                <?php else: ?>
                    <span style="color:#aaa;">No update submitted yet.</span>
                <?php endif; ?>
            </div>
        </div>

        <!-- FILE ATTACHMENT -->
        <div class="card card-full">
            <div class="card-title">
                <svg xmlns="http://www.w3.org/2000/svg" width="13" height="13"
                     viewBox="0 0 24 24" fill="none" stroke="#00e5ff"
                     stroke-width="2" style="margin-right:6px; vertical-align:middle;">
                    <path d="M21.44 11.05l-9.19 9.19a6 6 0 0 1-8.49-8.49l9.19-9.19
                             a4 4 0 0 1 5.66 5.66l-9.2 9.19a2 2 0 0 1-2.83-2.83l8.49-8.48"/>
                </svg>
                File Attachment
            </div>

            <?php if (!empty($t['task_file'])): ?>
                <div class="file-preview">
                    <?php if ($is_image): ?>
                        <img src="../uploads/<?= htmlspecialchars($t['task_file']) ?>"
                             alt="Task File">
                    <?php else: ?>
                        <svg xmlns="http://www.w3.org/2000/svg" width="52" height="52"
                             viewBox="0 0 24 24" fill="none" stroke="#00e5ff"
                             stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12
                                     a2 2 0 0 0 2-2V8z"/>
                            <polyline points="14 2 14 8 20 8"/>
                        </svg>
                        <span style="color:#aaa; font-size:13px;">
                            <?= htmlspecialchars($t['task_file']) ?>
                        </span>
                    <?php endif; ?>

                    <a class="download-btn"
                       href="../uploads/<?= htmlspecialchars($t['task_file']) ?>"
                       target="_blank" download>
                        <svg xmlns="http://www.w3.org/2000/svg" width="15" height="15"
                             viewBox="0 0 24 24" fill="none" stroke="black"
                             stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" y1="15" x2="12" y2="3"/>
                        </svg>
                        Download File
                    </a>
                </div>
            <?php else: ?>
                <div class="no-file">
                    <svg xmlns="http://www.w3.org/2000/svg" width="36" height="36"
                         viewBox="0 0 24 24" fill="none" stroke="#555"
                         stroke-width="1.5" style="display:block; margin:0 auto 8px;">
                        <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12
                                 a2 2 0 0 0 2-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                    </svg>
                    No file attached.
                </div>
            <?php endif; ?>

        </div>

    </div><!-- end view-grid -->

</div><!-- end content -->

</body>
</html>