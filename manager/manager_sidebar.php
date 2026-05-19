<?php
$current_page = basename($_SERVER['PHP_SELF']);
$name = $_SESSION['full_name'] ?? 'Manager';
?>

<div class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-logo">
        <h2>⚡ TASK WAVE</h2>
        <p>Management System</p>
    </div>

    <!-- USER BADGE -->
    <div class="user-badge">
        <div class="user-avatar">
            <?= strtoupper(substr($name, 0, 1)) ?>
        </div>
        <div>
            <div class="user-info-name"><?= htmlspecialchars($name) ?></div>
            <div class="user-info-role">Manager</div>
        </div>
    </div>

    <!-- NAV -->
    <div class="sidebar-nav">

        <div class="nav-label">Main Menu</div>

        <a href="manager_dashboard.php"
           class="<?= $current_page == 'manager_dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i>
            Dashboard
        </a>

        <a href="employee_list.php"
           class="<?= $current_page == 'employee_list.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-users"></i>
            Employees
        </a>

        <a href="assign_task.php"
           class="<?= $current_page == 'assign_task.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-circle-plus"></i>
            Assign Task
        </a>

        <a href="manager_track_progress.php"
           class="<?= $current_page == 'manager_track_progress.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-chart-line"></i>
            Track Progress
        </a>

    </div>

    <!-- LOGOUT -->
    <div class="sidebar-footer">
        <a href="../logout.php">
            <i class="fa-solid fa-right-from-bracket"></i>
            Logout
        </a>
    </div>

</div>