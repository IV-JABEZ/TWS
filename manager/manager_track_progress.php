    <?php
    session_start();
    include "../includes/db.php";

    if ($_SESSION['role'] != 'manager') {
        header("Location: ../index.php");
        exit();
    }

    $user_id = $_SESSION['user_id'];

    /* =========================
    SEARCH + FILTER
    ========================= */
    $search = isset($_GET['search']) ? mysqli_real_escape_string($conn, $_GET['search']) : "";
    $status_filter = isset($_GET['status']) ? $_GET['status'] : "";

    /* =========================
    QUERY
    ========================= */
    $query = "
        SELECT 
            t.task_id,
            t.task_title,
            t.task_status,
            t.task_file,
            t.task_description,
            t.due_date,
            u.full_name AS employee_name
        FROM tasks t
        JOIN users u ON t.assigned_to = u.user_id
        WHERE t.assigned_by = '$user_id'
    ";

    if (!empty($search)) {
        $query .= " AND t.task_title LIKE '%$search%'";
    }

    if (!empty($status_filter)) {
        $query .= " AND t.task_status='$status_filter'";
    }

    $query .= " ORDER BY t.task_id DESC";

    $tasks = $conn->query($query);
    ?>

    <!DOCTYPE html>
    <html>
    <head>
    <title>Track Progress</title>

    <?php include "../assets/manager_style.php"; ?>

    <style>

    /* PAGE TITLE */
    h2{
        font-family:Orbitron;
        color:#00e5ff;
        margin-bottom:20px;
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

    .btn{
        padding:10px 15px;
        background:#00e5ff;
        border:none;
        border-radius:8px;
        cursor:pointer;
        font-weight:bold;
    }

    .btn:hover{
        background:#00bcd4;
    }

    /* FILTER BUTTONS */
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

    /* TABLE */
    table{
        width:100%;
        border-collapse:collapse;
        background:rgba(255,255,255,0.05);
        border-radius:12px;
        overflow:hidden;
    }

    th,td{
        padding:14px;
        border-bottom:1px solid rgba(255,255,255,0.1);
        color:white;
        vertical-align:top;
    }

    th{
        background:rgba(0,229,255,0.15);
        color:#00e5ff;
    }

    /* STATUS BADGE */
    .status{
        padding:6px 10px;
        border-radius:6px;
        font-size:12px;
        display:inline-block;
    }

    .pending{ background:#ffb703; color:black; }
    .in_progress{ background:#00b4d8; color:white; }
    .completed{ background:#00e676; color:black; }

    /* IMAGE */
    img{
        width:60px;
        height:60px;
        object-fit:cover;
        border-radius:8px;
        cursor:pointer;
        transition:0.3s;
    }

    img:hover{
        transform:scale(1.1);
    }

    /* LAYOUT */
    .content{
        padding:30px;
    }

    .card{
        background:rgba(255,255,255,0.06);
        padding:20px;
        border-radius:12px;
        backdrop-filter:blur(10px);
    }

    </style>
    </head>

    <body>

    <?php include "manager_sidebar.php"; ?>

    <div class="content">

    <h2> Track Employee Progress</h2>

    <!-- FILTER BAR -->
    <div class="filter-bar">

        <form method="GET" style="display:flex; gap:10px;">
            <input type="text" name="search" class="input" placeholder="Search task..."
                value="<?= htmlspecialchars($search) ?>">

            <button class="btn">Search</button>
        </form>

        <div style="display:flex; gap:10px;">
            <a class="filter <?= empty($status_filter) ? 'active-filter' : '' ?>"
            href="?search=<?= urlencode($search) ?>">
                All
            </a>

            <a class="filter <?= ($status_filter=='pending')?'active-filter':'' ?>"
            href="?status=pending&search=<?= urlencode($search) ?>">
                Pending
            </a>

            <a class="filter <?= ($status_filter=='in_progress')?'active-filter':'' ?>"
            href="?status=in_progress&search=<?= urlencode($search) ?>">
                In Progress
            </a>

            <a class="filter <?= ($status_filter=='completed')?'active-filter':'' ?>"
            href="?status=completed&search=<?= urlencode($search) ?>">
                Completed
            </a>
        </div>

    </div>

    <!-- TABLE -->
    <div class="card">

    <table>
    <tr>
        <th>Task</th>
        <th>Employee</th>
        <th>Status</th>
        <th>Due Date</th>
        <th>Description</th>
        <th>File</th>
    </tr>

    <?php while($t = $tasks->fetch_assoc()){ ?>
    <tr>

        <td><?= $t['task_title'] ?></td>

        <td><?= $t['employee_name'] ?></td>

        <td>
            <span class="status <?= $t['task_status'] ?>">
                <?= strtoupper($t['task_status']) ?>
            </span>
        </td>

        <td><?= $t['due_date'] ?></td>

        <td style="max-width:250px;">
            <?= nl2br($t['description'] ?? 'No update yet') ?>
        </td>

        <td>
            <?php if(!empty($t['task_file'])){ ?>
                <a href="../uploads/<?= $t['task_file'] ?>" target="_blank">
                    <img src="../uploads/<?= $t['task_file'] ?>">
                </a>
            <?php } else { ?>
                <span style="color:#aaa;">No file</span>
            <?php } ?>
        </td>

    </tr>
    <?php } ?>

    </table>

    </div>

    </div>

    </body>
    </html>