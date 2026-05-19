<?php
session_start();
include "../includes/db.php";

if (!isset($_SESSION['role']) || $_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

$users = $conn->query("SELECT * FROM users WHERE role='employee'");

if (isset($_POST['assign'])) {

    $title       = mysqli_real_escape_string($conn, $_POST['title']);
    $description = mysqli_real_escape_string($conn, $_POST['description']);
    $assigned_to = mysqli_real_escape_string($conn, $_POST['assigned_to']);
    $due         = mysqli_real_escape_string($conn, $_POST['due']);
    $priority    = mysqli_real_escape_string($conn, $_POST['priority']);
    $fileName    = "";

    if (!empty($_FILES['file']['name'])) {
        $fileName = time() . "_" . basename($_FILES['file']['name']);
        move_uploaded_file($_FILES['file']['tmp_name'], "../uploads/" . $fileName);
    }

    $assigned_by = $_SESSION['user_id'];

    $sql = "
        INSERT INTO tasks (
            task_title, task_description, assigned_to,
            assigned_by, due_date, task_file, priority
        ) VALUES (
            '$title', '$description', '$assigned_to',
            '$assigned_by', '$due', '$fileName', '$priority'
        )
    ";

    if ($conn->query($sql)) {
        $_SESSION['assign_success'] = "Task assigned successfully!";
        header("Location: assign_task.php");
        exit();
    } else {
        $_SESSION['assign_error'] = "Error: " . $conn->error;
        header("Location: assign_task.php");
        exit();
    }
}

$success = $_SESSION['assign_success'] ?? '';
$error   = $_SESSION['assign_error']   ?? '';
unset($_SESSION['assign_success'], $_SESSION['assign_error']);
?>

<!DOCTYPE html>
<html>
<head>
<title>Assign Task</title>
<?php include "../assets/manager_style.php"; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

.content {
    padding: 35px;
    display: flex;
    flex-direction: column;
    align-items: center;
}

/* FORM CARD */
.form-card {
    width: 100%;
    max-width: 720px;
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(0,229,255,0.12);
    border-radius: 18px;
    padding: 36px 40px;
    box-shadow: 0 8px 40px rgba(0,0,0,0.35);
}

/* FORM HEADER */
.form-header {
    display: flex;
    align-items: center;
    gap: 14px;
    margin-bottom: 30px;
    padding-bottom: 18px;
    border-bottom: 1px solid rgba(0,229,255,0.1);
}

.form-header-icon {
    width: 44px;
    height: 44px;
    border-radius: 12px;
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.25);
    display: flex;
    align-items: center;
    justify-content: center;
    color: #00e5ff;
    font-size: 18px;
    flex-shrink: 0;
}

.form-header h2 {
    font-family: 'Orbitron';
    color: #00e5ff;
    font-size: 18px;
    margin: 0;
    letter-spacing: 1px;
}

.form-header p {
    color: #666;
    font-size: 12px;
    margin: 4px 0 0;
}

/* GRID */
.form-grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.full { grid-column: 1 / -1; }

/* FIELD GROUP */
.field-group {
    display: flex;
    flex-direction: column;
    gap: 6px;
}

.field-group label {
    font-size: 11px;
    color: #888;
    text-transform: uppercase;
    letter-spacing: 0.8px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 6px;
}

.field-group label i {
    color: rgba(0,229,255,0.5);
    font-size: 11px;
}

/* INPUTS */
.field-group input,
.field-group textarea,
.field-group select {
    width: 100%;
    padding: 11px 14px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.15);
    background: rgba(255,255,255,0.05);
    color: white;
    outline: none;
    font-size: 13px;
    font-family: 'Inter', sans-serif;
    transition: all 0.2s;
    box-sizing: border-box;
}

.field-group select {
    cursor: pointer;
}

.field-group select option {
    background: #0a0f2c;
    color: white;
}

.field-group input:focus,
.field-group select:focus,
.field-group textarea:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
    box-shadow: 0 0 12px rgba(0,229,255,0.15);
}

.field-group input::placeholder,
.field-group textarea::placeholder {
    color: #444;
}

.field-group textarea {
    height: 110px;
    resize: none;
    line-height: 1.6;
}

/* FILE UPLOAD */
.file-upload-wrapper {
    position: relative;
}

.file-upload-wrapper input[type="file"] {
    opacity: 0;
    position: absolute;
    top: 0; left: 0;
    width: 100%; height: 100%;
    cursor: pointer;
    z-index: 2;
}

.file-upload-label {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px dashed rgba(0,229,255,0.25);
    background: rgba(255,255,255,0.03);
    color: #666;
    font-size: 13px;
    cursor: pointer;
    transition: all 0.2s;
}

.file-upload-label i {
    font-size: 18px;
    color: rgba(0,229,255,0.4);
}

.file-upload-wrapper:hover .file-upload-label {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.05);
    color: #aaa;
}

.file-upload-wrapper:hover .file-upload-label i {
    color: #00e5ff;
}

#file-name-display {
    font-size: 12px;
    color: #00e5ff;
    margin-top: 5px;
    padding-left: 4px;
    min-height: 16px;
}

/* ── PRIORITY PILLS ── */
.priority-group {
    display: flex;
    gap: 10px;
}

.priority-option {
    flex: 1;
}

.priority-option input[type="radio"] {
    display: none;
}

.priority-option label {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 6px;
    padding: 10px;
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.1);
    background: rgba(255,255,255,0.04);
    color: #555;
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    white-space: nowrap;
    user-select: none;
    width: 100%;
    box-sizing: border-box;
}

.priority-option label:hover {
    opacity: 0.85;
}

/* SELECTED STATES via JS */
.priority-option label.selected-normal {
    color: #00e5ff;
    border-color: rgba(0,229,255,0.5);
    background: rgba(0,229,255,0.12);
    box-shadow: 0 0 14px rgba(0,229,255,0.2);
}

.priority-option label.selected-high {
    color: #ffb703;
    border-color: rgba(255,183,3,0.5);
    background: rgba(255,183,3,0.12);
    box-shadow: 0 0 14px rgba(255,183,3,0.2);
}

.priority-option label.selected-urgent {
    color: #ff4757;
    border-color: rgba(255,71,87,0.5);
    background: rgba(255,71,87,0.12);
    box-shadow: 0 0 14px rgba(255,71,87,0.2);
}

/* SUBMIT BUTTON */
.submit-btn {
    width: 100%;
    padding: 14px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    color: black;
    font-weight: 700;
    font-size: 14px;
    cursor: pointer;
    letter-spacing: 0.5px;
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 8px;
    transition: all 0.2s;
    box-shadow: 0 4px 20px rgba(0,229,255,0.2);
}

.submit-btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 6px 28px rgba(0,229,255,0.35);
}

.submit-btn:active {
    transform: translateY(0);
}

/* ALERT BANNERS */
.alert {
    width: 100%;
    max-width: 720px;
    padding: 13px 18px;
    border-radius: 10px;
    font-size: 13px;
    margin-bottom: 16px;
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

/* DIVIDER */
.form-divider {
    height: 1px;
    background: rgba(0,229,255,0.08);
    margin: 4px 0 6px;
    grid-column: 1 / -1;
}
</style>
</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

    <!-- ALERTS -->
    <?php if ($success): ?>
        <div class="alert alert-success">
            <i class="fa-solid fa-circle-check"></i>
            <?= htmlspecialchars($success) ?>
        </div>
    <?php endif; ?>

    <?php if ($error): ?>
        <div class="alert alert-error">
            <i class="fa-solid fa-circle-xmark"></i>
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- FORM CARD -->
    <div class="form-card">

        <div class="form-header">
            <div class="form-header-icon">
                <i class="fa-solid fa-circle-plus"></i>
            </div>
            <div>
                <h2>Assign Task</h2>
                <p>Fill in the details below to assign a new task to an employee.</p>
            </div>
        </div>

        <form method="POST" enctype="multipart/form-data">
        <div class="form-grid">

            <!-- TASK TITLE -->
            <div class="field-group full">
                <label><i class="fa-solid fa-tag"></i> Task Title</label>
                <input type="text" name="title" placeholder="Enter a clear task title..." required>
            </div>

            <div class="form-divider"></div>

            <!-- ASSIGN TO -->
            <div class="field-group">
                <label><i class="fa-solid fa-user"></i> Assign To</label>
                <select name="assigned_to" required>
                    <option value="">— Select Employee —</option>
                    <?php while($u = $users->fetch_assoc()): ?>
                        <option value="<?= $u['user_id'] ?>">
                            <?= htmlspecialchars($u['full_name']) ?>
                            <?= !empty($u['specialization']) ? '· ' . htmlspecialchars($u['specialization']) : '' ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>

            <!-- DUE DATE -->
            <div class="field-group">
                <label><i class="fa-solid fa-calendar-days"></i> Due Date</label>
                <input type="date" name="due" required>
            </div>

            <!-- PRIORITY -->
            <div class="field-group full">
                <label><i class="fa-solid fa-flag"></i> Priority Level</label>
                <div class="priority-group">

                    <div class="priority-option">
                        <input type="radio" name="priority" id="p_normal" value="normal" checked>
                        <label for="p_normal" class="lbl-normal">
                            <i class="fa-solid fa-circle-dot"></i> Normal
                        </label>
                    </div>

                    <div class="priority-option">
                        <input type="radio" name="priority" id="p_high" value="high">
                        <label for="p_high" class="lbl-high">
                            <i class="fa-solid fa-triangle-exclamation"></i> High
                        </label>
                    </div>

                    <div class="priority-option">
                        <input type="radio" name="priority" id="p_urgent" value="urgent">
                        <label for="p_urgent" class="lbl-urgent">
                            <i class="fa-solid fa-fire"></i> Urgent
                        </label>
                    </div>

                </div>
            </div>

            <div class="form-divider"></div>

            <!-- DESCRIPTION -->
            <div class="field-group full">
                <label><i class="fa-solid fa-align-left"></i> Task Description</label>
                <textarea name="description" placeholder="Describe what needs to be done..." required></textarea>
            </div>

            <!-- FILE UPLOAD -->
            <div class="field-group full">
                <label><i class="fa-solid fa-paperclip"></i> Attachment (optional)</label>
                <div class="file-upload-wrapper">
                    <input type="file" name="file" id="fileInput"
                           onchange="showFileName(this)">
                    <div class="file-upload-label">
                        <i class="fa-solid fa-cloud-arrow-up"></i>
                        <span id="file-label-text">Click to upload image or file</span>
                    </div>
                </div>
                <div id="file-name-display"></div>
            </div>

            <!-- SUBMIT -->
            <div class="full">
                <button type="submit" name="assign" class="submit-btn">
                    <i class="fa-solid fa-paper-plane"></i>
                    Assign Task
                </button>
            </div>

        </div>
        </form>

    </div>

</div>

<script>
// FILE NAME DISPLAY
function showFileName(input) {
    const display = document.getElementById('file-name-display');
    const label   = document.getElementById('file-label-text');
    if (input.files && input.files[0]) {
        const name = input.files[0].name;
        label.textContent   = name;
        display.textContent = '✔ ' + name + ' selected';
    } else {
        label.textContent   = 'Click to upload image or file';
        display.textContent = '';
    }
}

// PRIORITY HIGHLIGHT
const priorityMap = {
    p_normal:  'selected-normal',
    p_high:    'selected-high',
    p_urgent:  'selected-urgent'
};

function updatePriority() {
    document.querySelectorAll('.priority-option input[type="radio"]').forEach(function(radio) {
        const lbl = document.querySelector('label[for="' + radio.id + '"]');
        lbl.classList.remove('selected-normal', 'selected-high', 'selected-urgent');
        if (radio.checked) {
            lbl.classList.add(priorityMap[radio.id]);
        }
    });
}

document.querySelectorAll('.priority-option input[type="radio"]').forEach(function(radio) {
    radio.addEventListener('change', updatePriority);
});

// Highlight default on load
updatePriority();
</script>

</body>
</html>