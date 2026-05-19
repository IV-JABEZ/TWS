<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

/* =========================
   ACTIVATE / DEACTIVATE
========================= */
if (isset($_GET['toggle'])) {
    $id = (int) $_GET['toggle'];

    $get = $conn->query("SELECT status FROM users WHERE user_id='$id'");
    $row = $get->fetch_assoc();

    $newStatus = ($row['status'] == 'active') ? 'inactive' : 'active';
    $conn->query("UPDATE users SET status='$newStatus' WHERE user_id='$id'");

    header("Location: employee_list.php");
    exit();
}

/* =========================
   SEARCH
========================= */
$search = "";

if (isset($_GET['search'])) {
    $search = mysqli_real_escape_string($conn, $_GET['search']);

    $employees = $conn->query("
        SELECT * FROM users 
        WHERE role='employee' 
        AND (
            full_name LIKE '%$search%' 
            OR email LIKE '%$search%' 
            OR specialization LIKE '%$search%'
        )
    ");
} else {
    $employees = $conn->query("SELECT * FROM users WHERE role='employee'");
}

$total = $employees->num_rows;
?>

<!DOCTYPE html>
<html>
<head>
<title>Employees</title>

<?php include "../assets/manager_style.php"; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body {
    margin: 0;
    font-family: Inter, sans-serif;
    background: #0a0f2c;
    color: white;
}

.main {
    margin-left: 260px;
    padding: 40px;
}

/* PAGE HEADER */
.page-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 28px;
    flex-wrap: wrap;
    gap: 12px;
}

.page-header h2 {
    font-family: Orbitron;
    color: #00e5ff;
    margin: 0;
    font-size: 22px;
    letter-spacing: 1px;
}

.total-badge {
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.3);
    color: #00e5ff;
    padding: 6px 14px;
    border-radius: 20px;
    font-size: 13px;
    font-weight: 600;
}

/* SEARCH BAR */
.search-box {
    display: flex;
    gap: 10px;
    margin-bottom: 22px;
}

.search-box input {
    flex: 1;
    padding: 12px 16px;
    border-radius: 10px;
    border: 1px solid rgba(0,229,255,0.2);
    background: rgba(255,255,255,0.06);
    color: white;
    outline: none;
    font-size: 14px;
    transition: border 0.2s;
}

.search-box input:focus {
    border-color: #00e5ff;
    background: rgba(0,229,255,0.06);
}

.search-box input::placeholder { color: #aaa; }

.search-box button {
    padding: 12px 20px;
    border: none;
    border-radius: 10px;
    background: #00e5ff;
    color: black;
    cursor: pointer;
    font-weight: bold;
    font-size: 14px;
    transition: 0.2s;
    display: flex;
    align-items: center;
    gap: 7px;
}

.search-box button:hover { background: #00bcd4; }

/* TABLE WRAPPER */
.table-wrapper {
    background: rgba(255,255,255,0.04);
    border: 1px solid rgba(0,229,255,0.1);
    border-radius: 16px;
    overflow: hidden;
    box-shadow: 0 4px 30px rgba(0,0,0,0.3);
}

/* TABLE */
table {
    width: 100%;
    border-collapse: collapse;
}

thead tr {
    background: rgba(0,229,255,0.15);
}

th {
    padding: 14px 16px;
    color: #00e5ff;
    font-size: 12px;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 1px;
    text-align: left;
    border-bottom: 1px solid rgba(0,229,255,0.2);
    white-space: nowrap;
}

tbody tr {
    transition: background 0.2s;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

tbody tr:last-child { border-bottom: none; }

tbody tr:hover {
    background: rgba(0,229,255,0.05);
}

td {
    padding: 14px 16px;
    font-size: 14px;
    color: #e0e0e0;
    vertical-align: middle;
}

/* ID BADGE */
.id-badge {
    background: rgba(0,229,255,0.1);
    border: 1px solid rgba(0,229,255,0.2);
    color: #00e5ff;
    padding: 3px 10px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 600;
    display: inline-block;
}

/* AVATAR */
.employee-cell {
    display: flex;
    align-items: center;
    gap: 12px;
}

.avatar {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    background: linear-gradient(135deg, #00e5ff, #0072ff);
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 15px;
    font-weight: bold;
    color: black;
    flex-shrink: 0;
}

.employee-name {
    font-weight: 600;
    color: white;
    font-size: 14px;
}

/* EMAIL */
.email-text {
    color: #aaa;
    font-size: 13px;
}

/* SPECIALIZATION PILL */
.spec-pill {
    background: rgba(255,255,255,0.07);
    border: 1px solid rgba(255,255,255,0.12);
    color: #ccc;
    padding: 4px 12px;
    border-radius: 20px;
    font-size: 12px;
    display: inline-block;
}

.spec-none {
    color: #555;
    font-size: 13px;
    font-style: italic;
}

/* STATUS */
.status-badge {
    padding: 5px 12px;
    border-radius: 20px;
    font-size: 12px;
    font-weight: 700;
    display: inline-flex;
    align-items: center;
    gap: 6px;
}

.status-badge.active {
    background: rgba(0,255,127,0.12);
    border: 1px solid rgba(0,255,127,0.3);
    color: #00ff7f;
}

.status-badge.inactive {
    background: rgba(255,71,87,0.12);
    border: 1px solid rgba(255,71,87,0.3);
    color: #ff4757;
}

.status-dot {
    width: 7px;
    height: 7px;
    border-radius: 50%;
    display: inline-block;
}

.active .status-dot  { background: #00ff7f; }
.inactive .status-dot { background: #ff4757; }

/* ACTION BUTTONS */
.action-group {
    display: flex;
    align-items: center;
    gap: 7px;
    flex-wrap: wrap;
}

.btn {
    padding: 7px 14px;
    border: none;
    border-radius: 7px;
    cursor: pointer;
    font-weight: 600;
    font-size: 12px;
    text-decoration: none;
    display: inline-flex;
    align-items: center;
    gap: 5px;
    transition: all 0.2s;
    white-space: nowrap;
}

.btn-deactivate {
    background: rgba(255,71,87,0.15);
    border: 1px solid rgba(255,71,87,0.35);
    color: #ff4757;
}

.btn-deactivate:hover {
    background: #ff4757;
    color: white;
}

.btn-activate {
    background: rgba(0,255,127,0.12);
    border: 1px solid rgba(0,255,127,0.3);
    color: #00ff7f;
}

.btn-activate:hover {
    background: #00ff7f;
    color: black;
}

.btn-assign {
    background: rgba(0,229,255,0.12);
    border: 1px solid rgba(0,229,255,0.3);
    color: #00e5ff;
}

.btn-assign:hover {
    background: #00e5ff;
    color: black;
}

.btn-view {
    background: rgba(255,255,255,0.06);
    border: 1px solid rgba(255,255,255,0.15);
    color: #ccc;
    padding: 7px 10px;
}

.btn-view:hover {
    background: rgba(0,229,255,0.15);
    border-color: #00e5ff;
    color: #00e5ff;
}

/* EMPTY STATE */
.empty-state {
    text-align: center;
    padding: 50px 20px;
}

.empty-state i {
    font-size: 42px;
    color: rgba(0,229,255,0.2);
    margin-bottom: 12px;
    display: block;
}

.empty-state p {
    color: #555;
    font-size: 15px;
}
</style>
</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="main">

    <!-- PAGE HEADER -->
    <div class="page-header">
        <h2><i class="fa-solid fa-users" style="margin-right:10px;"></i>Employee List</h2>
        <span class="total-badge">
            <i class="fa-solid fa-circle-check" style="margin-right:5px;"></i>
            <?= $total ?> Employee<?= $total != 1 ? 's' : '' ?> Found
        </span>
    </div>

    <!-- SEARCH -->
    <form method="GET" class="search-box">
        <input
            type="text"
            name="search"
            placeholder="Search by name, email or specialization..."
            value="<?= htmlspecialchars($search) ?>">
        <button type="submit">
            <i class="fa-solid fa-magnifying-glass"></i> Search
        </button>
    </form>

    <!-- TABLE -->
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Employee</th>
                    <th>Email</th>
                    <th>Specialization</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>

            <?php if ($total > 0): ?>
            <?php while($e = $employees->fetch_assoc()): ?>

            <tr>
                <!-- ID -->
                <td>
                    <span class="id-badge">#<?= $e['user_id'] ?></span>
                </td>

                <!-- EMPLOYEE NAME + AVATAR -->
                <td>
                    <div class="employee-cell">
                        <div class="avatar">
                            <?= strtoupper(substr($e['full_name'], 0, 1)) ?>
                        </div>
                        <span class="employee-name">
                            <?= htmlspecialchars($e['full_name']) ?>
                        </span>
                    </div>
                </td>

                <!-- EMAIL -->
                <td>
                    <span class="email-text">
                        <i class="fa-solid fa-envelope" style="margin-right:5px; opacity:0.4;"></i>
                        <?= htmlspecialchars($e['email']) ?>
                    </span>
                </td>

                <!-- SPECIALIZATION -->
                <td>
                    <?php if (!empty($e['specialization'])): ?>
                        <span class="spec-pill">
                            <?= htmlspecialchars($e['specialization']) ?>
                        </span>
                    <?php else: ?>
                        <span class="spec-none">— N/A —</span>
                    <?php endif; ?>
                </td>

                <!-- STATUS -->
                <td>
                    <span class="status-badge <?= $e['status'] ?>">
                        <span class="status-dot"></span>
                        <?= strtoupper($e['status']) ?>
                    </span>
                </td>

                <!-- ACTIONS -->
                <td>
                    <div class="action-group">

                        <?php if ($e['status'] == 'active'): ?>
                            <a class="btn btn-deactivate" href="?toggle=<?= $e['user_id'] ?>">
                                <i class="fa-solid fa-ban"></i> Deactivate
                            </a>
                        <?php else: ?>
                            <a class="btn btn-activate" href="?toggle=<?= $e['user_id'] ?>">
                                <i class="fa-solid fa-circle-check"></i> Activate
                            </a>
                        <?php endif; ?>

                        <a class="btn btn-assign" href="assign_task.php?user_id=<?= $e['user_id'] ?>">
                            <i class="fa-solid fa-plus"></i> Assign Task
                        </a>

                       
                    </div>
                </td>
            </tr>

            <?php endwhile; ?>
            <?php else: ?>
            <tr>
                <td colspan="6">
                    <div class="empty-state">
                        <i class="fa-solid fa-user-slash"></i>
                        <p>No employees found<?= !empty($search) ? " for \"" . htmlspecialchars($search) . "\"" : "" ?></p>
                    </div>
                </td>
            </tr>
            <?php endif; ?>

            </tbody>
        </table>
    </div>

</div>

</body>
</html>