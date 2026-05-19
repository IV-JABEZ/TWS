<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

$id = (int) $_SESSION['user_id'];

/* FLASH MESSAGES */
$success = $_SESSION['task_update_success'] ?? '';
$error   = $_SESSION['task_update_error']   ?? '';
unset($_SESSION['task_update_success'], $_SESSION['task_update_error']);

/* SEARCH + FILTER */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$status = isset($_GET['status']) ? mysqli_real_escape_string($conn, $_GET['status']) : "";

/* QUERY */
$query = "SELECT * FROM tasks WHERE assigned_to=$id";
if (!empty($search)) $query .= " AND task_title LIKE '%$search%'";
if (!empty($status)) $query .= " AND task_status='$status'";
$query .= " ORDER BY task_id DESC";
$result = $conn->query($query);

/* COUNTS */
$total       = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id")->fetch_assoc()['c'];
$pending     = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='pending'")->fetch_assoc()['c'];
$in_progress = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='in_progress'")->fetch_assoc()['c'];
$done        = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_to=$id AND task_status='completed'")->fetch_assoc()['c'];
?>

<!DOCTYPE html>
<html>
<head>
<title>My Tasks</title>
<?php include "../assets/employee_style.php"; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
/* PRIORITY BADGES */
.priority-badge {
    display: inline-flex;
    align-items: center;
    gap: 5px;
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 11px;
    font-weight: 700;
}

.p-urgent {
    background: rgba(255,59,59,0.15);
    border: 1px solid rgba(255,59,59,0.4);
    color: #ff3b3b;
}

.p-high {
    background: rgba(255,183,3,0.15);
    border: 1px solid rgba(255,183,3,0.4);
    color: #ffb703;
}

.p-normal {
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.3);
    color: #00e5ff;
}

/* FILE THUMB */
.file-thumb {
    width: 42px;
    height: 42px;
    object-fit: cover;
    border-radius: 7px;
    border: 1px solid rgba(0,229,255,0.25);
}

/* UPDATE BUTTON */
.update-btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 7px 14px;
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.3);
    color: #00e5ff;
    border-radius: 8px;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-decoration: none;
    white-space: nowrap;
}

.update-btn:hover {
    background: #00e5ff;
    color: black;
}

/* FLASH BANNERS */
.alert {
    padding: 13px 18px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 18px;
    display: flex;
    align-items: center;
    gap: 10px;
    font-weight: 500;
}

.alert-success {
    background: rgba(0,230,118,0.1);
    border: 1px solid rgba(0,230,118,0.3);
    color: #00e676;
}

.alert-error {
    background: rgba(255,71,87,0.1);
    border: 1px solid rgba(255,71,87,0.3);
    color: #ff4757;
}

/* MODAL */
.modal {
    display: none;
    position: fixed;
    top: 0; left: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.75);
    backdrop-filter: blur(3px);
    justify-content: center;
    align-items: center;
    z-index: 999;
}

.modal-content {
    background: rgba(12, 17, 50, 0.97);
    border: 1px solid rgba(0,229,255,0.2);
    border-radius: 16px;
    padding: 30px;
    width: 440px;
    max-width: 95%;
    color: white;
    position: relative;
    box-shadow: 0 20px 60px rgba(0,0,0,0.5);
}

.modal-content h3 {
    font-family: 'Orbitron';
    color: #00e5ff;
    margin: 0 0 20px;
    font-size: 15px;
    letter-spacing: 1px;
}

.modal-content label {
    font-size: 11px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    display: block;
    margin: 12px 0 5px;
}

.modal-content select,
.modal-content textarea,
.modal-content input[type="file"] {
    width: 100%;
    padding: 10px 12px;
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(0,229,255,0.2);
    border-radius: 8px;
    color: white;
    outline: none;
    font-size: 13px;
    font-family: 'Inter', sans-serif;
    box-sizing: border-box;
    transition: 0.2s;
}

.modal-content select option { background: #0a0f2c; }

.modal-content select:focus,
.modal-content textarea:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
    box-shadow: 0 0 8px rgba(0,229,255,0.15);
}

.modal-content textarea {
    height: 100px;
    resize: none;
    line-height: 1.6;
}

.modal-content input[type="file"] {
    color: #aaa;
    font-size: 12px;
    cursor: pointer;
}

.modal-submit {
    width: 100%;
    margin-top: 18px;
    padding: 12px;
    border: none;
    border-radius: 10px;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    color: black;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    box-shadow: 0 4px 20px rgba(0,229,255,0.2);
}

.modal-submit:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 28px rgba(0,229,255,0.3);
}

.modal-close {
    position: absolute;
    top: 16px; right: 20px;
    font-size: 22px;
    cursor: pointer;
    color: rgba(0,229,255,0.6);
    transition: color 0.2s;
    line-height: 1;
    background: none;
    border: none;
    padding: 0;
    width: auto;
}

.modal-close:hover { color: #00e5ff; }
</style>
</head>
<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

    <!-- PAGE HEADER -->
    <div style="display:flex; align-items:center; justify-content:space-between;
                margin-bottom:24px; flex-wrap:wrap; gap:12px;">
        <h2 style="margin:0;">
            <i class="fa-solid fa-list-check" style="font-size:18px; margin-right:8px;"></i>
            Update My Tasks
        </h2>
        <span style="background:rgba(0,229,255,0.08); border:1px solid rgba(0,229,255,0.2);
                     color:#00e5ff; padding:6px 14px; border-radius:20px;
                     font-size:12px; font-weight:600;">
            <?= $total ?> Task<?= $total != 1 ? 's' : '' ?> Total
        </span>
    </div>

    <!-- STAT CARDS -->
    <div class="cards" style="grid-template-columns: repeat(4, 1fr);">
        <div class="card">
            <h3><?= $total ?></h3>
            <p><i class="fa-solid fa-layer-group" style="margin-right:5px; opacity:0.5;"></i>All</p>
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

    <!-- FLASH MESSAGES -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i> <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>
    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-xmark"></i> <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- FILTER BAR -->
    <div style="display:flex; flex-wrap:wrap; gap:10px; align-items:center; margin-bottom:24px;">
        <form method="GET" style="display:flex; gap:8px; align-items:center;">
            <input type="text" name="search" class="input"
                   placeholder="Search task title..."
                   value="<?= htmlspecialchars($search) ?>">
            <input type="hidden" name="status" value="<?= htmlspecialchars($status) ?>">
            <button type="submit" class="btn" style="padding:10px 14px;">
                <i class="fa fa-search"></i>
            </button>
        </form>
        <div style="display:flex; gap:8px; flex-wrap:wrap;">
            <a class="filter <?= $status==''            ?'active-filter':'' ?>"
               href="?search=<?= urlencode($search) ?>">All</a>
            <a class="filter <?= $status=='pending'     ?'active-filter':'' ?>"
               href="?status=pending&search=<?= urlencode($search) ?>">Pending</a>
            <a class="filter <?= $status=='in_progress' ?'active-filter':'' ?>"
               href="?status=in_progress&search=<?= urlencode($search) ?>">In Progress</a>
            <a class="filter <?= $status=='completed'   ?'active-filter':'' ?>"
               href="?status=completed&search=<?= urlencode($search) ?>">Completed</a>
        </div>
    </div>

    <?php
    $priorities = [
        'urgent' => ['icon' => 'fa-solid fa-fire',                 'color' => '#ff4757', 'label' => 'Urgent Tasks',         'class' => 'p-urgent'],
        'high'   => ['icon' => 'fa-solid fa-triangle-exclamation', 'color' => '#ffb703', 'label' => 'High Priority Tasks',  'class' => 'p-high'],
        'normal' => ['icon' => 'fa-solid fa-circle-dot',           'color' => '#00e5ff', 'label' => 'Normal Tasks',         'class' => 'p-normal'],
    ];

    foreach ($priorities as $pkey => $pinfo):
        $result->data_seek(0);
        $rows = [];
        while ($row = $result->fetch_assoc()) {
            if ($row['priority'] == $pkey) $rows[] = $row;
        }
        $count = count($rows);
    ?>

    <h3 class="section-title" style="color:<?= $pinfo['color'] ?>;">
        <i class="<?= $pinfo['icon'] ?>" style="color:<?= $pinfo['color'] ?>;"></i>
        <?= $pinfo['label'] ?>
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
                <th>Status</th>
                <th>Priority</th>
                <th>File</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        <?php if ($count > 0): ?>
        <?php foreach ($rows as $row): ?>
        <tr>
            <td>
                <span style="font-weight:500; color:white;">
                    <?= htmlspecialchars($row['task_title']) ?>
                </span>
            </td>

            <td>
                <span class="badge <?= $row['task_status'] ?>">
                    <?= strtoupper(str_replace('_', ' ', $row['task_status'])) ?>
                </span>
            </td>

            <td>
                <span class="priority-badge <?= $pinfo['class'] ?>">
                    <i class="fa-solid <?= str_replace('fa-solid ', '', $pinfo['icon']) ?>"></i>
                    <?= strtoupper($pkey) ?>
                </span>
            </td>

            <td>
                <?php if (!empty($row['task_file'])): ?>
                    <a href="../uploads/<?= htmlspecialchars($row['task_file']) ?>" target="_blank">
                        <img class="file-thumb"
                             src="../uploads/<?= htmlspecialchars($row['task_file']) ?>"
                             alt="file">
                    </a>
                <?php else: ?>
                    <span style="color:#444; font-size:12px;">— none —</span>
                <?php endif; ?>
            </td>

            <td>
                <button class="update-btn"
                        onclick="openModal(<?= $row['task_id'] ?>,'<?= $row['task_status'] ?>')">
                    <i class="fa-solid fa-pen-to-square"></i> Update
                </button>
            </td>
        </tr>
        <?php endforeach; ?>
        <?php else: ?>
        <tr>
            <td colspan="5">
                <div style="text-align:center; padding:28px; color:#444;">
                    <i class="fa-solid fa-inbox"
                       style="font-size:28px; display:block; margin-bottom:8px;"></i>
                    No <?= strtolower($pinfo['label']) ?> found
                </div>
            </td>
        </tr>
        <?php endif; ?>
        </tbody>
    </table>
    </div>

    <?php endforeach; ?>

</div>

<!-- UPDATE MODAL -->
<div id="modal" class="modal">
    <div class="modal-content">

        <button class="modal-close" onclick="closeModal()">&times;</button>

        <h3><i class="fa-solid fa-pen-to-square" style="margin-right:8px;"></i>Update Task</h3>

        <form method="POST" action="update_work_status.php" enctype="multipart/form-data">
            <input type="hidden" name="task_id" id="task_id">

            <label>Status</label>
            <select name="status" id="modal_status">
                <option value="pending">Pending</option>
                <option value="in_progress">In Progress</option>
                <option value="completed">Completed</option>
            </select>

            <label>Progress Message</label>
            <textarea name="description"
                      placeholder="Describe what you've done or any updates..."
                      required></textarea>

            <label>Upload File (optional)</label>
            <input type="file" name="file">

            <button type="submit" class="modal-submit">
                <i class="fa-solid fa-paper-plane"></i> Submit Update
            </button>
        </form>

    </div>
</div>

<script>
function openModal(id, status) {
    document.getElementById('modal').style.display = 'flex';
    document.getElementById('task_id').value       = id;
    document.getElementById('modal_status').value  = status;
}

function closeModal() {
    document.getElementById('modal').style.display = 'none';
}

window.onclick = function(e) {
    if (e.target == document.getElementById('modal')) closeModal();
}
</script>

</body>
</html>