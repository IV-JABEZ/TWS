<?php
$current_page = basename($_SERVER['PHP_SELF']);
$name = $_SESSION['full_name'] ?? 'Employee';
$spec = $_SESSION['specialization'] ?? '';
?>

<div class="sidebar">

    <!-- LOGO -->
    <div class="sidebar-logo">
        <h2>⚡ TASK WAVE</h2>
        <p>Employee Portal</p>
    </div>

    <!-- USER BADGE -->
    <div class="user-badge">
        <div class="user-avatar">
            <?= strtoupper(substr($name, 0, 1)) ?>
        </div>
        <div>
            <div class="user-info-name"><?= htmlspecialchars($name) ?></div>
            <div class="user-info-role">
                <?= !empty($spec) ? htmlspecialchars($spec) : 'Employee' ?>
            </div>
        </div>
    </div>

    <!-- NAV -->
    <div class="sidebar-nav">

        <div class="nav-label">Main Menu</div>

        <a href="employee_dashboard.php"
           class="<?= $current_page == 'employee_dashboard.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-gauge-high"></i>
            Dashboard
        </a>

        <a href="my_task.php"
           class="<?= $current_page == 'my_task.php' ? 'active' : '' ?>">
            <i class="fa-solid fa-list-check"></i>
            Update My Tasks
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