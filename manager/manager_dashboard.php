<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$search        = "";
$status_filter = "";
if (isset($_GET['search']))  $search        = mysqli_real_escape_string($conn, $_GET['search']);
if (isset($_GET['status']))  $status_filter = $_GET['status'];

$total       = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id'")->fetch_assoc()['c'];
$pending     = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='pending'")->fetch_assoc()['c'];
$in_progress = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='in_progress'")->fetch_assoc()['c'];
$done        = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='completed'")->fetch_assoc()['c'];

$query = "
    SELECT t.*, u.full_name
    FROM tasks t
    JOIN users u ON t.assigned_to = u.user_id
    WHERE t.assigned_by='$user_id'
";
if (!empty($search))        $query .= " AND t.task_title LIKE '%$search%'";
if (!empty($status_filter)) $query .= " AND t.task_status='$status_filter'";
$query .= " ORDER BY t.task_id DESC";
$tasks = $conn->query($query);

$edit_task = null;
$users     = $conn->query("SELECT * FROM users WHERE role='employee'");
if (isset($_GET['edit_id'])) {
    $edit_id = intval($_GET['edit_id']);
    $res = $conn->query("SELECT * FROM tasks WHERE task_id='$edit_id' AND assigned_by='$user_id'");
    if ($res && $res->num_rows > 0) $edit_task = $res->fetch_assoc();
}

if (isset($_POST['update_task'])) {
    $id        = intval($_POST['task_id']);
    $title     = mysqli_real_escape_string($conn, $_POST['title']);
    $user      = intval($_POST['assigned_to']);
    $due       = $_POST['due_date'];
    $file_name = $_POST['old_file'];
    if (!empty($_FILES['task_file']['name'])) {
        $file_name = time() . "_" . $_FILES['task_file']['name'];
        move_uploaded_file($_FILES['task_file']['tmp_name'], "../uploads/" . $file_name);
    }
    $conn->query("UPDATE tasks SET task_title='$title', assigned_to='$user', due_date='$due', task_file='$file_name' WHERE task_id='$id' AND assigned_by='$user_id'");
    header("Location: manager_dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Manager Dashboard</title>
<?php include "../assets/manager_style.php"; ?>
<style>
*{box-sizing:border-box;}

/* PAGE */
.content{padding:30px;}
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
.page-title{font-size:20px;font-weight:600;color:#fff;display:flex;align-items:center;gap:10px;}
.page-title i{color:#00e5ff;}
.total-pill{background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.25);color:#00e5ff;padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;}

/* STAT CARDS */
.stat-grid{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;margin-bottom:24px;}
.stat-card{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:18px 20px;cursor:pointer;transition:border-color 0.2s,background 0.2s;text-decoration:none;display:block;}
.stat-card:hover{background:rgba(255,255,255,0.08);border-color:rgba(0,229,255,0.3);}
.stat-card.active{border-color:#00e5ff;background:rgba(0,229,255,0.07);}
.stat-icon{width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center;font-size:18px;margin-bottom:14px;}
.stat-card-label{font-size:12px;color:#aaa;margin-bottom:6px;}
.stat-card-value{font-size:30px;font-weight:700;}
.stat-card-sub{font-size:11px;margin-top:6px;opacity:0.6;}
.progress-bar{height:3px;border-radius:2px;margin-top:14px;background:rgba(255,255,255,0.08);}
.progress-fill{height:3px;border-radius:2px;}

/* CHARTS ROW */
.charts-row{display:grid;grid-template-columns:1fr 220px;gap:14px;margin-bottom:24px;}
.chart-card{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:20px;}
.chart-card-title{font-size:13px;color:#aaa;margin-bottom:14px;}
.donut-card{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:14px;padding:20px;display:flex;flex-direction:column;align-items:center;}
.legend-item{display:flex;align-items:center;gap:8px;font-size:12px;color:#bbb;margin-bottom:6px;width:100%;}
.legend-dot{width:10px;height:10px;border-radius:3px;flex-shrink:0;}
.legend-right{margin-left:auto;font-weight:600;color:#fff;}

/* TOOLBAR */
.toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;}
.search-box{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:8px 14px;flex:1;min-width:200px;}
.search-box i{color:#666;font-size:15px;}
.search-box input{border:none;background:transparent;outline:none;font-size:13px;color:#fff;width:100%;}
.search-box input::placeholder{color:#555;}
.filter-pills{display:flex;gap:8px;flex-wrap:wrap;}
.fpill{padding:7px 16px;border-radius:20px;border:1px solid rgba(255,255,255,0.12);font-size:12px;cursor:pointer;color:#aaa;background:transparent;text-decoration:none;transition:all 0.15s;}
.fpill:hover{border-color:rgba(0,229,255,0.4);color:#00e5ff;}
.fpill.active{background:rgba(0,229,255,0.12);border-color:#00e5ff;color:#00e5ff;font-weight:600;}

/* TABLE */
.table-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;overflow:hidden;}
table{width:100%;border-collapse:collapse;table-layout:fixed;}
thead th{font-size:11px;font-weight:600;color:#666;text-transform:uppercase;letter-spacing:.06em;padding:12px 14px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.07);background:rgba(255,255,255,0.03);}
th:nth-child(1){width:6%;}th:nth-child(2){width:27%;}th:nth-child(3){width:19%;}
th:nth-child(4){width:13%;}th:nth-child(5){width:13%;}th:nth-child(6){width:8%;}th:nth-child(7){width:14%;}
tbody tr{border-bottom:1px solid rgba(255,255,255,0.05);transition:background 0.12s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:rgba(255,255,255,0.04);}
td{padding:12px 14px;font-size:13px;color:#ccc;vertical-align:middle;}
.id-badge{font-size:11px;color:#555;font-weight:600;}
.task-name{font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;}
.avatar{width:28px;height:28px;border-radius:50%;background:rgba(0,229,255,0.15);border:1px solid rgba(0,229,255,0.25);display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#00e5ff;flex-shrink:0;}
.emp-cell{display:flex;align-items:center;gap:8px;}
.emp-name{font-size:12px;color:#bbb;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.b-pending{background:rgba(255,183,3,0.15);color:#ffb703;border:1px solid rgba(255,183,3,0.25);}
.b-in_progress{background:rgba(0,180,216,0.15);color:#00b4d8;border:1px solid rgba(0,180,216,0.25);}
.b-completed{background:rgba(0,230,118,0.15);color:#00e676;border:1px solid rgba(0,230,118,0.25);}
.due-ok{color:#555;font-size:12px;}
.due-soon{color:#ffb703;font-size:12px;font-weight:600;}
.due-over{color:#ff5252;font-size:12px;font-weight:600;}
.preview{width:34px;height:34px;border-radius:8px;object-fit:cover;border:1px solid rgba(255,255,255,0.1);}
.no-file{color:#444;font-size:12px;}
.action-btns{display:flex;gap:6px;}
.icon-btn{width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.1);background:transparent;cursor:pointer;display:inline-flex;align-items:center;justify-content:center;font-size:13px;color:#888;transition:all 0.15s;text-decoration:none;}
.icon-btn.edit:hover{background:rgba(0,229,255,0.12);border-color:#00e5ff;color:#00e5ff;}
.icon-btn.del:hover{background:rgba(255,82,82,0.12);border-color:#ff5252;color:#ff5252;}
.empty-row td{text-align:center;padding:48px;color:#444;}
.empty-row i{font-size:36px;display:block;margin-bottom:10px;}

/* MODAL */
.modal-overlay{position:fixed;inset:0;background:rgba(0,0,0,0.7);backdrop-filter:blur(4px);display:flex;align-items:center;justify-content:center;z-index:1000;}
.modal-box{background:#111;border:1px solid rgba(0,229,255,0.2);border-radius:16px;padding:28px;width:100%;max-width:440px;position:relative;}
.modal-box h3{font-size:16px;font-weight:600;color:#fff;margin-bottom:20px;display:flex;align-items:center;gap:8px;}
.modal-box h3 i{color:#00e5ff;}
.modal-close{position:absolute;top:16px;right:16px;width:32px;height:32px;border-radius:8px;border:1px solid rgba(255,255,255,0.1);background:transparent;cursor:pointer;color:#888;font-size:18px;display:flex;align-items:center;justify-content:center;text-decoration:none;transition:all 0.15s;}
.modal-close:hover{background:rgba(255,82,82,0.12);border-color:#ff5252;color:#ff5252;}
.modal-box label{display:block;font-size:12px;color:#888;margin-bottom:6px;margin-top:14px;}
.modal-box input[type=text],
.modal-box input[type=date],
.modal-box select{width:100%;padding:10px 12px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.06);color:#fff;font-size:13px;outline:none;}
.modal-box input[type=text]:focus,
.modal-box input[type=date]:focus,
.modal-box select:focus{border-color:#00e5ff;}
.modal-box select option{background:#111;color:#fff;}
.modal-box input[type=file]{width:100%;padding:8px;border-radius:10px;border:1px solid rgba(255,255,255,0.1);background:rgba(255,255,255,0.04);color:#888;font-size:12px;}
.btn-save{width:100%;margin-top:20px;padding:12px;background:#00e5ff;border:none;border-radius:10px;cursor:pointer;font-weight:700;font-size:14px;color:#000;transition:background 0.15s;}
.btn-save:hover{background:#00bcd4;}
</style>
</head>
<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="page-title">
      <i class="fa-solid fa-gauge-high"></i>
      Manager Dashboard
    </div>
    <span class="total-pill"><?= $total ?> Task<?= $total != 1 ? 's' : '' ?> Total</span>
  </div>

  <!-- STAT CARDS (clickable filters) -->
  <div class="stat-grid">

    <a class="stat-card <?= empty($status_filter) ? 'active' : '' ?>"
       href="?search=<?= urlencode($search) ?>">
      <div class="stat-icon" style="background:rgba(255,255,255,0.07);">
        <i class="fa-solid fa-layer-group" style="color:#aaa;"></i>
      </div>
      <div class="stat-card-label">All Tasks</div>
      <div class="stat-card-value" style="color:#fff;"><?= $total ?></div>
      <div class="stat-card-sub">Total assigned</div>
      <div class="progress-bar"><div class="progress-fill" style="width:100%;background:#555;"></div></div>
    </a>

    <a class="stat-card <?= $status_filter=='pending' ? 'active' : '' ?>"
       href="?status=pending&search=<?= urlencode($search) ?>">
      <div class="stat-icon" style="background:rgba(255,183,3,0.12);">
        <i class="fa-solid fa-clock" style="color:#ffb703;"></i>
      </div>
      <div class="stat-card-label">Pending</div>
      <div class="stat-card-value" style="color:#ffb703;"><?= $pending ?></div>
      <div class="stat-card-sub">Awaiting start</div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $total>0?round($pending/$total*100):0 ?>%;background:#ffb703;"></div>
      </div>
    </a>

    <a class="stat-card <?= $status_filter=='in_progress' ? 'active' : '' ?>"
       href="?status=in_progress&search=<?= urlencode($search) ?>">
      <div class="stat-icon" style="background:rgba(0,180,216,0.12);">
        <i class="fa-solid fa-spinner" style="color:#00b4d8;"></i>
      </div>
      <div class="stat-card-label">In Progress</div>
      <div class="stat-card-value" style="color:#00b4d8;"><?= $in_progress ?></div>
      <div class="stat-card-sub">Currently active</div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $total>0?round($in_progress/$total*100):0 ?>%;background:#00b4d8;"></div>
      </div>
    </a>

    <a class="stat-card <?= $status_filter=='completed' ? 'active' : '' ?>"
       href="?status=completed&search=<?= urlencode($search) ?>">
      <div class="stat-icon" style="background:rgba(0,230,118,0.12);">
        <i class="fa-solid fa-circle-check" style="color:#00e676;"></i>
      </div>
      <div class="stat-card-label">Completed</div>
      <div class="stat-card-value" style="color:#00e676;"><?= $done ?></div>
      <div class="stat-card-sub">Tasks finished</div>
      <div class="progress-bar">
        <div class="progress-fill" style="width:<?= $total>0?round($done/$total*100):0 ?>%;background:#00e676;"></div>
      </div>
    </a>

  </div>

  <!-- CHARTS ROW -->
  <div class="charts-row">
    <div class="chart-card">
      <div class="chart-card-title">Task completion trend</div>
      <div style="position:relative;height:160px;">
        <canvas id="barChart"></canvas>
      </div>
    </div>
    <div class="donut-card">
      <div class="chart-card-title" style="align-self:flex-start;width:100%;">Status breakdown</div>
      <div style="position:relative;width:120px;height:120px;margin-bottom:14px;">
        <canvas id="donutChart"></canvas>
      </div>
      <div style="width:100%;">
        <div class="legend-item">
          <span class="legend-dot" style="background:#ffb703;"></span>Pending
          <span class="legend-right"><?= $pending ?></span>
        </div>
        <div class="legend-item">
          <span class="legend-dot" style="background:#00b4d8;"></span>In Progress
          <span class="legend-right"><?= $in_progress ?></span>
        </div>
        <div class="legend-item">
          <span class="legend-dot" style="background:#00e676;"></span>Completed
          <span class="legend-right"><?= $done ?></span>
        </div>
      </div>
    </div>
  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <form method="GET" style="display:flex;gap:8px;flex:1;min-width:200px;">
      <div class="search-box">
        <i class="fa fa-search"></i>
        <input type="text" name="search" placeholder="Search task title..."
               value="<?= htmlspecialchars($search) ?>">
      </div>
      <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter) ?>">
    </form>
    <div class="filter-pills">
      <a class="fpill <?= empty($status_filter)?'active':'' ?>" href="?search=<?= urlencode($search) ?>">All</a>
      <a class="fpill <?= $status_filter=='pending'?'active':'' ?>" href="?status=pending&search=<?= urlencode($search) ?>">Pending</a>
      <a class="fpill <?= $status_filter=='in_progress'?'active':'' ?>" href="?status=in_progress&search=<?= urlencode($search) ?>">In Progress</a>
      <a class="fpill <?= $status_filter=='completed'?'active':'' ?>" href="?status=completed&search=<?= urlencode($search) ?>">Completed</a>
    </div>
  </div>

  <!-- TABLE -->
  <div class="table-card">
    <table>
      <thead>
        <tr>
          <th>ID</th><th>Task</th><th>Employee</th>
          <th>Status</th><th>Due Date</th><th>File</th><th>Actions</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($tasks->num_rows > 0): ?>
      <?php while ($t = $tasks->fetch_assoc()): ?>
      <tr>
        <td><span class="id-badge">#<?= $t['task_id'] ?></span></td>
        <td><span class="task-name"><?= htmlspecialchars($t['task_title']) ?></span></td>
        <td>
          <div class="emp-cell">
            <div class="avatar"><?= strtoupper(substr($t['full_name'],0,1)) ?></div>
            <span class="emp-name"><?= htmlspecialchars($t['full_name']) ?></span>
          </div>
        </td>
        <td>
          <span class="badge b-<?= $t['task_status'] ?>">
            <?php
              $icons = ['pending'=>'fa-clock','in_progress'=>'fa-spinner','completed'=>'fa-circle-check'];
              $labels = ['pending'=>'Pending','in_progress'=>'In Progress','completed'=>'Completed'];
            ?>
            <i class="fa-solid <?= $icons[$t['task_status']] ?>"></i>
            <?= $labels[$t['task_status']] ?>
          </span>
        </td>
        <td>
          <?php
            $due   = new DateTime($t['due_date']);
            $today = new DateTime();
            $diff  = $today->diff($due);
            $past  = $today > $due;
            if ($past && $t['task_status'] != 'completed')
              echo "<span class='due-over'><i class='fa-solid fa-triangle-exclamation'></i> ".$due->format('M d, Y')."</span>";
            elseif (!$past && $diff->days <= 3)
              echo "<span class='due-soon'><i class='fa-solid fa-hourglass-half'></i> ".$due->format('M d, Y')."</span>";
            else
              echo "<span class='due-ok'>".$due->format('M d, Y')."</span>";
          ?>
        </td>
        <td>
          <?php if ($t['task_file']): ?>
            <a href="../uploads/<?= htmlspecialchars($t['task_file']) ?>" target="_blank">
              <img src="../uploads/<?= htmlspecialchars($t['task_file']) ?>" class="preview">
            </a>
          <?php else: ?>
            <span class="no-file">— none —</span>
          <?php endif; ?>
        </td>
        <td>
          <div class="action-btns">
            <a class="icon-btn edit"
               href="?edit_id=<?= $t['task_id'] ?>&search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>"
               title="Edit Task">
              <i class="fa-solid fa-pen-to-square"></i>
            </a>
            <form method="POST" action="delete_task.php" style="display:inline;"
                  onsubmit="return confirm('Delete this task?');">
              <input type="hidden" name="task_id" value="<?= $t['task_id'] ?>">
              <button type="submit" class="icon-btn del" title="Delete Task">
                <i class="fa-solid fa-trash"></i>
              </button>
            </form>
          </div>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php else: ?>
      <tr class="empty-row">
        <td colspan="7">
          <i class="fa-solid fa-inbox"></i>
          No tasks found<?= !empty($search) ? ' for "'.htmlspecialchars($search).'"' : '' ?>
        </td>
      </tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>

<!-- EDIT MODAL -->
<?php if ($edit_task): ?>
<div class="modal-overlay">
  <div class="modal-box">
    <a class="modal-close"
       href="manager_dashboard.php?search=<?= urlencode($search) ?>&status=<?= urlencode($status_filter) ?>"
       title="Close">&times;</a>
    <h3><i class="fa-solid fa-pen-to-square"></i> Edit Task</h3>
    <form method="POST" enctype="multipart/form-data">
      <input type="hidden" name="task_id"  value="<?= $edit_task['task_id'] ?>">
      <input type="hidden" name="old_file" value="<?= htmlspecialchars($edit_task['task_file']) ?>">
      <label>Task Title</label>
      <input type="text" name="title" value="<?= htmlspecialchars($edit_task['task_title']) ?>" required>
      <label>Assign To</label>
      <select name="assigned_to">
        <?php while ($u = $users->fetch_assoc()): ?>
        <option value="<?= $u['user_id'] ?>" <?= $u['user_id']==$edit_task['assigned_to']?'selected':'' ?>>
          <?= htmlspecialchars($u['full_name']) ?>
        </option>
        <?php endwhile; ?>
      </select>
      <label>Due Date</label>
      <input type="date" name="due_date" value="<?= htmlspecialchars($edit_task['due_date']) ?>">
      <?php if ($edit_task['task_file']): ?>
        <label>Current File</label>
        <img src="../uploads/<?= htmlspecialchars($edit_task['task_file']) ?>"
             style="display:block;width:60px;height:60px;border-radius:8px;object-fit:cover;margin-bottom:6px;border:1px solid rgba(255,255,255,0.1);">
      <?php endif; ?>
      <label>Replace File (optional)</label>
      <input type="file" name="task_file">
      <button type="submit" name="update_task" class="btn-save">
        <i class="fa fa-save" style="margin-right:6px;"></i> Update Task
      </button>
    </form>
  </div>
</div>
<?php endif; ?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/4.4.1/chart.umd.js"></script>
<script>
new Chart(document.getElementById('barChart'), {
  type: 'bar',
  data: {
    labels: ['Week 1','Week 2','Week 3','Week 4','Week 5'],
    datasets: [
      {label:'Pending',    data:[2,3,<?= $pending ?>,3,<?= $pending ?>], backgroundColor:'#ffb703'},
      {label:'In Progress',data:[1,2,<?= $in_progress ?>,4,<?= $in_progress ?>], backgroundColor:'#00b4d8'},
      {label:'Completed',  data:[0,1,<?= $done ?>,2,<?= $done ?>], backgroundColor:'#00e676'}
    ]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    plugins:{legend:{display:false}},
    scales:{
      x:{grid:{display:false}, ticks:{color:'#555',font:{size:11}}},
      y:{grid:{color:'rgba(255,255,255,0.05)'}, ticks:{color:'#555',stepSize:1,font:{size:11}}}
    },
    interaction:{mode:'index',intersect:false}
  }
});

new Chart(document.getElementById('donutChart'), {
  type: 'doughnut',
  data:{
    labels:['Pending','In Progress','Completed'],
    datasets:[{
      data:[<?= $pending ?>,<?= $in_progress ?>,<?= $done ?>],
      backgroundColor:['#ffb703','#00b4d8','#00e676'],
      borderWidth:0, hoverOffset:4
    }]
  },
  options:{
    responsive:true, maintainAspectRatio:false,
    cutout:'72%',
    plugins:{legend:{display:false}}
  }
});
</script>
</body>
</html>