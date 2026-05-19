<?php
session_start();
include "../includes/db.php";

if ($_SESSION['role'] != 'manager') {
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION['user_id'];

$search        = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
$status_filter = isset($_GET['status']) ? $_GET['status'] : "";

$total       = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id'")->fetch_assoc()['c'];
$pending     = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='pending'")->fetch_assoc()['c'];
$in_progress = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='in_progress'")->fetch_assoc()['c'];
$done        = $conn->query("SELECT COUNT(*) as c FROM tasks WHERE assigned_by='$user_id' AND task_status='completed'")->fetch_assoc()['c'];

$query = "
    SELECT t.task_id, t.task_title, t.task_status, t.task_file,
           t.task_description, t.due_date, u.full_name AS employee_name
    FROM tasks t
    JOIN users u ON t.assigned_to = u.user_id
    WHERE t.assigned_by = '$user_id'
";
if (!empty($search))        $query .= " AND t.task_title LIKE '%$search%'";
if (!empty($status_filter)) $query .= " AND t.task_status='$status_filter'";
$query .= " ORDER BY t.task_id DESC";
$tasks = $conn->query($query);
?>
<!DOCTYPE html>
<html>
<head>
<title>Track Progress</title>
<?php include "../assets/manager_style.php"; ?>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
*{box-sizing:border-box;}

.content{padding:30px;}

/* PAGE HEADER */
.page-header{display:flex;align-items:center;justify-content:space-between;margin-bottom:24px;flex-wrap:wrap;gap:12px;}
.page-title{font-size:20px;font-weight:600;color:#fff;display:flex;align-items:center;gap:10px;}
.page-title i{color:#00e5ff;}
.total-pill{background:rgba(0,229,255,0.08);border:1px solid rgba(0,229,255,0.25);color:#00e5ff;padding:6px 16px;border-radius:20px;font-size:12px;font-weight:600;}

/* MINI STAT ROW */
.mini-stats{display:grid;grid-template-columns:repeat(3,1fr);gap:12px;margin-bottom:22px;}
.mini-card{background:rgba(255,255,255,0.05);border:1px solid rgba(255,255,255,0.08);border-radius:12px;padding:14px 18px;cursor:pointer;text-decoration:none;display:block;transition:border-color 0.2s;}
.mini-card:hover{border-color:rgba(0,229,255,0.3);}
.mini-card.active{border-color:#00e5ff;background:rgba(0,229,255,0.07);}
.mini-card-top{display:flex;align-items:center;justify-content:space-between;margin-bottom:8px;}
.mini-card-label{font-size:12px;color:#888;}
.mini-card-icon{width:30px;height:30px;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:14px;}
.mini-card-value{font-size:26px;font-weight:700;}
.mini-bar{height:3px;border-radius:2px;margin-top:10px;background:rgba(255,255,255,0.07);}
.mini-bar-fill{height:3px;border-radius:2px;}

/* TOOLBAR */
.toolbar{display:flex;gap:10px;flex-wrap:wrap;align-items:center;margin-bottom:16px;}
.search-wrap{display:flex;align-items:center;gap:8px;background:rgba(255,255,255,0.06);border:1px solid rgba(255,255,255,0.1);border-radius:10px;padding:8px 14px;flex:1;min-width:200px;}
.search-wrap i{color:#555;font-size:14px;}
.search-wrap input{border:none;background:transparent;outline:none;font-size:13px;color:#fff;width:100%;}
.search-wrap input::placeholder{color:#444;}
.search-wrap button{border:none;background:transparent;color:#00e5ff;cursor:pointer;font-size:13px;padding:0;}
.filter-pills{display:flex;gap:8px;flex-wrap:wrap;}
.fpill{padding:7px 16px;border-radius:20px;border:1px solid rgba(255,255,255,0.1);font-size:12px;cursor:pointer;color:#aaa;background:transparent;text-decoration:none;transition:all 0.15s;}
.fpill:hover{border-color:rgba(0,229,255,0.4);color:#00e5ff;}
.fpill.active{background:rgba(0,229,255,0.12);border-color:#00e5ff;color:#00e5ff;font-weight:600;}

/* TABLE */
.table-card{background:rgba(255,255,255,0.04);border:1px solid rgba(255,255,255,0.08);border-radius:14px;overflow:hidden;}
table{width:100%;border-collapse:collapse;table-layout:fixed;}
thead th{font-size:11px;font-weight:600;color:#555;text-transform:uppercase;letter-spacing:.06em;padding:12px 14px;text-align:left;border-bottom:1px solid rgba(255,255,255,0.07);background:rgba(255,255,255,0.03);}
th:nth-child(1){width:20%;}th:nth-child(2){width:16%;}th:nth-child(3){width:12%;}
th:nth-child(4){width:13%;}th:nth-child(5){width:25%;}th:nth-child(6){width:8%;}th:nth-child(7){width:6%;}
tbody tr{border-bottom:1px solid rgba(255,255,255,0.05);transition:background 0.12s;}
tbody tr:last-child{border-bottom:none;}
tbody tr:hover{background:rgba(255,255,255,0.04);}
td{padding:13px 14px;font-size:13px;color:#ccc;vertical-align:middle;}
.task-name{font-weight:600;color:#fff;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;display:block;font-size:13px;}
.task-id{font-size:11px;color:#444;margin-top:2px;}
.avatar{width:28px;height:28px;border-radius:50%;background:rgba(0,229,255,0.12);border:1px solid rgba(0,229,255,0.2);display:inline-flex;align-items:center;justify-content:center;font-size:10px;font-weight:700;color:#00e5ff;flex-shrink:0;}
.emp-cell{display:flex;align-items:center;gap:8px;}
.emp-name{font-size:12px;color:#bbb;white-space:nowrap;overflow:hidden;text-overflow:ellipsis;}
.badge{display:inline-flex;align-items:center;gap:4px;padding:4px 10px;border-radius:20px;font-size:11px;font-weight:600;}
.b-pending{background:rgba(255,183,3,0.12);color:#ffb703;border:1px solid rgba(255,183,3,0.2);}
.b-in_progress{background:rgba(0,180,216,0.12);color:#00b4d8;border:1px solid rgba(0,180,216,0.2);}
.b-completed{background:rgba(0,230,118,0.12);color:#00e676;border:1px solid rgba(0,230,118,0.2);}
.due-ok{color:#555;font-size:12px;}
.due-soon{color:#ffb703;font-size:12px;font-weight:600;}
.due-over{color:#ff5252;font-size:12px;font-weight:600;}
.msg-text{font-size:12px;color:#aaa;line-height:1.5;display:-webkit-box;-webkit-line-clamp:2;-webkit-box-orient:vertical;overflow:hidden;}
.no-msg{color:#444;font-size:12px;font-style:italic;}
.preview{width:36px;height:36px;border-radius:8px;object-fit:cover;border:1px solid rgba(255,255,255,0.1);}
.no-file{color:#444;font-size:12px;}
.view-btn{width:32px;height:32px;border-radius:8px;border:1px solid rgba(0,229,255,0.25);background:rgba(0,229,255,0.07);display:inline-flex;align-items:center;justify-content:center;color:#00e5ff;font-size:13px;transition:all 0.15s;text-decoration:none;}
.view-btn:hover{background:#00e5ff;color:#000;border-color:#00e5ff;}
.empty-td{text-align:center;padding:48px;color:#444;}
.empty-td i{font-size:36px;display:block;margin-bottom:10px;}
</style>
</head>
<body>

<?php include "manager_sidebar.php"; ?>

<div class="content">

  <!-- PAGE HEADER -->
  <div class="page-header">
    <div class="page-title">
      <i class="fa-solid fa-chart-line"></i>
      Track Employee Progress
    </div>
    <span class="total-pill"><?= $total ?> Task<?= $total!=1?'s':'' ?> Total</span>
  </div>

  <!-- MINI STAT CARDS (clickable) -->
  <div class="mini-stats">

    <a class="mini-card <?= $status_filter=='pending'?'active':'' ?>"
       href="?status=pending&search=<?= urlencode($search) ?>">
      <div class="mini-card-top">
        <span class="mini-card-label">Pending</span>
        <div class="mini-card-icon" style="background:rgba(255,183,3,0.12);">
          <i class="fa-solid fa-clock" style="color:#ffb703;"></i>
        </div>
      </div>
      <div class="mini-card-value" style="color:#ffb703;"><?= $pending ?></div>
      <div class="mini-bar">
        <div class="mini-bar-fill" style="width:<?= $total>0?round($pending/$total*100):0 ?>%;background:#ffb703;"></div>
      </div>
    </a>

    <a class="mini-card <?= $status_filter=='in_progress'?'active':'' ?>"
       href="?status=in_progress&search=<?= urlencode($search) ?>">
      <div class="mini-card-top">
        <span class="mini-card-label">In Progress</span>
        <div class="mini-card-icon" style="background:rgba(0,180,216,0.12);">
          <i class="fa-solid fa-spinner" style="color:#00b4d8;"></i>
        </div>
      </div>
      <div class="mini-card-value" style="color:#00b4d8;"><?= $in_progress ?></div>
      <div class="mini-bar">
        <div class="mini-bar-fill" style="width:<?= $total>0?round($in_progress/$total*100):0 ?>%;background:#00b4d8;"></div>
      </div>
    </a>

    <a class="mini-card <?= $status_filter=='completed'?'active':'' ?>"
       href="?status=completed&search=<?= urlencode($search) ?>">
      <div class="mini-card-top">
        <span class="mini-card-label">Completed</span>
        <div class="mini-card-icon" style="background:rgba(0,230,118,0.12);">
          <i class="fa-solid fa-circle-check" style="color:#00e676;"></i>
        </div>
      </div>
      <div class="mini-card-value" style="color:#00e676;"><?= $done ?></div>
      <div class="mini-bar">
        <div class="mini-bar-fill" style="width:<?= $total>0?round($done/$total*100):0 ?>%;background:#00e676;"></div>
      </div>
    </a>

  </div>

  <!-- TOOLBAR -->
  <div class="toolbar">
    <form method="GET" style="display:flex;gap:8px;flex:1;min-width:200px;">
      <div class="search-wrap">
        <i class="fa fa-search"></i>
        <input type="text" name="search" placeholder="Search task..."
               value="<?= htmlspecialchars($search) ?>">
        <input type="hidden" name="status" value="<?= htmlspecialchars($status_filter) ?>">
        <button type="submit">Go</button>
      </div>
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
          <th>Task</th><th>Employee</th><th>Status</th>
          <th>Due Date</th><th>Latest Update</th><th>File</th><th>View</th>
        </tr>
      </thead>
      <tbody>
      <?php if ($tasks->num_rows > 0): ?>
      <?php while ($t = $tasks->fetch_assoc()): ?>
      <tr>
        <td>
          <span class="task-name"><?= htmlspecialchars($t['task_title']) ?></span>
          <div class="task-id">#<?= $t['task_id'] ?></div>
        </td>
        <td>
          <div class="emp-cell">
            <div class="avatar"><?= strtoupper(substr($t['employee_name'],0,1)) ?></div>
            <span class="emp-name"><?= htmlspecialchars($t['employee_name']) ?></span>
          </div>
        </td>
        <td>
          <?php
            $icons  = ['pending'=>'fa-clock','in_progress'=>'fa-spinner','completed'=>'fa-circle-check'];
            $labels = ['pending'=>'Pending','in_progress'=>'In Progress','completed'=>'Completed'];
          ?>
          <span class="badge b-<?= $t['task_status'] ?>">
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
          <?php if (!empty($t['task_description'])): ?>
            <div class="msg-text"><?= nl2br(htmlspecialchars($t['task_description'])) ?></div>
          <?php else: ?>
            <span class="no-msg">No update yet</span>
          <?php endif; ?>
        </td>
        <td>
          <?php if (!empty($t['task_file'])): ?>
            <a href="../uploads/<?= htmlspecialchars($t['task_file']) ?>" target="_blank">
              <img src="../uploads/<?= htmlspecialchars($t['task_file']) ?>" class="preview">
            </a>
          <?php else: ?>
            <span class="no-file">—</span>
          <?php endif; ?>
        </td>
        <td>
          <a class="view-btn" href="view_task.php?id=<?= $t['task_id'] ?>" title="View Task">
            <i class="fa-solid fa-eye"></i>
          </a>
        </td>
      </tr>
      <?php endwhile; ?>
      <?php else: ?>
      <tr><td colspan="7" class="empty-td">
        <i class="fa-solid fa-inbox"></i>
        No tasks found<?= !empty($search)?' for "'.htmlspecialchars($search).'"':'' ?>
      </td></tr>
      <?php endif; ?>
      </tbody>
    </table>
  </div>

</div>
</body>
</html>