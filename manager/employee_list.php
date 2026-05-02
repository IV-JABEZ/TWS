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

    $id = $_GET['toggle'];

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
?>

<!DOCTYPE html>
<html>
<head>
<title>Employees</title>

<?php include "../assets/manager_style.php"; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>
body{
    margin:0;
    font-family:Inter;
    background:#0a0f2c;
    color:white;
}

.main{
    margin-left:260px;
    padding:40px;
}

h2{
    font-family:Orbitron;
    color:#00e5ff;
}

/* SEARCH BAR */
.search-box{
    display:flex;
    gap:10px;
    margin-bottom:20px;
}

.search-box input{
    flex:1;
    padding:12px;
    border-radius:10px;
    border:1px solid rgba(0,229,255,0.2);
    background:rgba(255,255,255,0.08);
    color:white;
    outline:none;
}

.search-box input::placeholder{
    color:#aaa;
}

.search-box button{
    padding:12px 18px;
    border:none;
    border-radius:10px;
    background:#00e5ff;
    color:black;
    cursor:pointer;
    font-weight:bold;
}

.search-box button:hover{
    background:#00bcd4;
}

/* TABLE */
table{
    width:100%;
    border-collapse:collapse;
    background:rgba(255,255,255,0.08);
    backdrop-filter:blur(10px);
    border-radius:12px;
    overflow:hidden;
}

th{
    background:#00e5ff;
    color:black;
    padding:12px;
}

td{
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.1);
}

/* STATUS */
.active{
    color:#00ff7f;
    font-weight:bold;
}

.inactive{
    color:#ff4757;
    font-weight:bold;
}

/* BUTTONS */
.btn{
    padding:8px 12px;
    border:none;
    border-radius:6px;
    cursor:pointer;
    font-weight:bold;
    text-decoration:none;
    display:inline-block;
}

.activate{
    background:#00ff7f;
    color:black;
}

.deactivate{
    background:#ff4757;
    color:white;
}

.btn:hover{
    opacity:0.8;
}
</style>

</head>

<body>

<?php include "manager_sidebar.php"; ?>

<div class="main">

<h2>Employees List</h2>

<!-- SEARCH -->
<form method="GET" class="search-box">
    <input 
        type="text" 
        name="search" 
        placeholder="Search employee..." 
        value="<?= htmlspecialchars($search) ?>"
    >
    <button type="submit">
        <i class="fa-solid fa-magnifying-glass"></i>
    </button>
</form>

<table>
<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Email</th>
    <th>Specialization</th>
    <th>Status</th>
    <th>Action</th>
</tr>

<?php if($employees->num_rows > 0){ ?>
<?php while($e = $employees->fetch_assoc()){ ?>

<tr>
    <td><?= $e['user_id'] ?></td>
    <td><?= $e['full_name'] ?></td>
    <td><?= $e['email'] ?></td>
    <td><?= $e['specialization'] ?></td>

    <td class="<?= $e['status'] ?>">
        <?= strtoupper($e['status']) ?>
    </td>

    <td>

    <!-- ACTIVATE / DEACTIVATE FIRST -->
    <?php if ($e['status'] == 'active') { ?>
        <a class="btn deactivate" href="?toggle=<?= $e['user_id'] ?>">
            Deactivate
        </a>
    <?php } else { ?>
        <a class="btn activate" href="?toggle=<?= $e['user_id'] ?>">
            Activate
        </a>
    <?php } ?>

    <!-- ASSIGN TASK (AFTER TOGGLE BUTTON) -->
    <a href="assign_task.php?user_id=<?= $e['user_id'] ?>" 
       class="btn" 
       style="background:#00e5ff; color:black; margin-left:5px;">
       Assign Task
    </a>

</td>
</tr>

<?php } ?>
<?php } else { ?>
<tr>
    <td colspan="6" style="text-align:center; color:#aaa; padding:20px;">
        No employees found
    </td>
</tr>
<?php } ?>

</table>

</div>

</body>
</html>