<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">
    <h2>TASK WAVE</h2>

    <a href="employee_dashboard.php"
       class="<?= $current_page == 'employee_dashboard.php' ? 'active' : '' ?>">
       Dashboard
    </a>

    <a href="my_task.php"
       class="<?= $current_page == 'my_task.php' ? 'active' : '' ?>">
       Update My Tasks
    </a>

    <a href="../logout.php">Logout</a>
</div>