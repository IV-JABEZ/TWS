<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'employee') {
    header("Location: ../index.php");
    exit();
}

$id = $_SESSION['user_id'];

/* SEARCH + FILTER */
$search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$status = isset($_GET['status']) ? $_GET['status'] : "";

/* QUERY */
$query = "SELECT * FROM tasks WHERE assigned_to=$id";

if (!empty($search)) {
    $query .= " AND task_title LIKE '%$search%'";
}

if (!empty($status)) {
    $query .= " AND task_status='$status'";
}

$query .= " ORDER BY task_id DESC";

$result = $conn->query($query);
?>

<!DOCTYPE html>
<html>
<head>
<title>My Tasks</title>

<?php include "../assets/employee_style.php"; ?>

<style>

/* SAME STYLE AS DASHBOARD */
h2, h3{
    font-family: Orbitron;
    color:#00e5ff;
}

/* FILTER BAR */
.filter-bar{
    display:flex;
    flex-wrap:wrap;
    gap:10px;
    margin-bottom:20px;
}

.input{
    padding:10px;
    border-radius:8px;
    border:none;
    background:rgba(255,255,255,0.08);
    color:white;
    outline:none;
}

.filter{
    padding:8px 14px;
    border-radius:20px;
    border:1px solid #00e5ff;
    color:#00e5ff;
    text-decoration:none;
    font-size:13px;
    transition:0.3s;
}

.filter:hover{
    background:#00e5ff;
    color:black;
}

.active-filter{
    background:#00e5ff;
    color:black;
}

/* TABLE STYLE (same as dashboard) */
table{
    width:100%;
    border-collapse:collapse;
    margin-bottom:30px;
    background:rgba(255,255,255,0.05);
    border-radius:10px;
    overflow:hidden;
}

th,td{
    padding:12px;
    border-bottom:1px solid rgba(255,255,255,0.1);
    color:white;
}

th{
    background:rgba(0,229,255,0.15);
    color:#00e5ff;
}

/* PRIORITY TAGS */
.urgent{ background:#ff3b3b; padding:5px 10px; border-radius:6px; color:white; }
.high{ background:#ffb703; padding:5px 10px; border-radius:6px; color:black; }
.normal{ background:#00e5ff; padding:5px 10px; border-radius:6px; color:black; }

/* BUTTON */
.btn{
    background:#00e5ff;
    border:none;
    padding:6px 12px;
    border-radius:6px;
    cursor:pointer;
}

.btn:hover{
    background:#00bcd4;
}

/* MODAL */
.modal{
    display:none;
    position:fixed;
    top:0;
    left:0;
    width:100%;
    height:100%;
    background:rgba(0,0,0,0.8);
    justify-content:center;
    align-items:center;
}

.modal-content{
    background:rgba(255,255,255,0.08);
    padding:25px;
    border-radius:12px;
    width:380px;
    color:white;
}

input,  textarea{
    width:100%;
    padding:10px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:rgba(255,255,255,0.1);
    color:white;
    outline:none;
}
select{width:100%;
    padding:10px;
    margin-top:10px;
    border:none;
    border-radius:8px;
    background:rgba(255,255,255,0.1);
    color:black;
    outline:none;
}
.close{
    float:right;
    cursor:pointer;
    color:#00e5ff;
}

</style>
</head>

<body>

<?php include "employee_sidebar.php"; ?>

<div class="content">

<h2>My Tasks</h2>

<!-- FILTER BAR -->
<div class="filter-bar">

<form method="GET" style="display:flex; gap:10px;">
    <input class="input" type="text" name="search" placeholder="Search task title..."
        value="<?= htmlspecialchars($search) ?>">
    <button class="btn">Search</button>
</form>

<a class="filter <?= $status==''?'active-filter':'' ?>" href="?search=<?= urlencode($search) ?>">All</a>
<a class="filter <?= $status=='pending'?'active-filter':'' ?>" href="?status=pending&search=<?= urlencode($search) ?>">Pending</a>
<a class="filter <?= $status=='in_progress'?'active-filter':'' ?>" href="?status=in_progress&search=<?= urlencode($search) ?>">In Progress</a>
<a class="filter <?= $status=='completed'?'active-filter':'' ?>" href="?status=completed&search=<?= urlencode($search) ?>">Completed</a>

</div>

<!-- URGENT -->
<h3> Urgent Tasks</h3>
<table>
<tr><th>Task</th><th>Status</th><th>Priority</th><th>File</th><th>Action</th></tr>

<?php
$result->data_seek(0);
while($row = $result->fetch_assoc()){
if($row['priority']=='urgent'){
?>
<tr>
<td><?= $row['task_title'] ?></td>
<td><?= strtoupper($row['task_status']) ?></td>
<td><span class="urgent">URGENT</span></td>
<td>
<?php if($row['task_file']){ ?>
<a href="../uploads/<?= $row['task_file'] ?>" target="_blank">
<img src="../uploads/<?= $row['task_file'] ?>" width="50">
</a>
<?php } ?>
</td>
<td><button class="btn" onclick="openModal(<?= $row['task_id'] ?>,'<?= $row['task_status'] ?>')">Update</button></td>
</tr>
<?php }} ?>
</table>

<!-- HIGH -->
<h3> High Tasks</h3>
<table>
<tr><th>Task</th><th>Status</th><th>Priority</th><th>File</th><th>Action</th></tr>

<?php
$result->data_seek(0);
while($row = $result->fetch_assoc()){
if($row['priority']=='high'){
?>
<tr>
<td><?= $row['task_title'] ?></td>
<td><?= strtoupper($row['task_status']) ?></td>
<td><span class="high">HIGH</span></td>
<td>
<?php if($row['task_file']){ ?>
<a href="../uploads/<?= $row['task_file'] ?>" target="_blank">
<img src="../uploads/<?= $row['task_file'] ?>" width="50">
</a>
<?php } ?>
</td>
<td><button class="btn" onclick="openModal(<?= $row['task_id'] ?>,'<?= $row['task_status'] ?>')">Update</button></td>
</tr>
<?php }} ?>
</table>

<!-- NORMAL -->
<h3> Normal Tasks</h3>
<table>
<tr><th>Task</th><th>Status</th><th>Priority</th><th>File</th><th>Action</th></tr>

<?php
$result->data_seek(0);
while($row = $result->fetch_assoc()){
if($row['priority']=='normal'){
?>
<tr>
<td><?= $row['task_title'] ?></td>
<td><?= strtoupper($row['task_status']) ?></td>
<td><span class="normal">NORMAL</span></td>
<td>
<?php if($row['task_file']){ ?>
<a href="../uploads/<?= $row['task_file'] ?>" target="_blank">
<img src="../uploads/<?= $row['task_file'] ?>" width="50">
</a>
<?php } ?>
</td>
<td><button class="btn" onclick="openModal(<?= $row['task_id'] ?>,'<?= $row['task_status'] ?>')">Update</button></td>
</tr>
<?php }} ?>
</table>

</div>

<!-- MODAL -->
<div id="modal" class="modal">
<div class="modal-content">

<span class="close" onclick="closeModal()">×</span>

<form method="POST" action="update_work_status.php" enctype="multipart/form-data">

<input type="hidden" name="task_id" id="task_id">

<label>Status</label>
<select name="status" id="status">
    <option value="pending">Pending</option>
    <option value="in_progress">In Progress</option>
    <option value="completed">Completed</option>
</select>

<label>Message</label>
<textarea name="description" required></textarea>

<label>Upload File</label>
<input type="file" name="file">

<button class="btn" type="submit">Update Progress</button>

</form>

</div>
</div>

<script>
function openModal(id,status){
    document.getElementById("modal").style.display="flex";
    document.getElementById("task_id").value=id;
    document.getElementById("status").value=status;
}

function closeModal(){
    document.getElementById("modal").style.display="none";
}
window.onclick=function(e){
    if(e.target==document.getElementById("modal")){
        closeModal();
    }
}
</script>

</body>
</html>