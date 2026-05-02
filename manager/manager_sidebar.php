<?php
$current_page = basename($_SERVER['PHP_SELF']);
?>

<div class="sidebar">

<h2>TASK WAVE</h2>

<a href="manager_dashboard.php"
   class="<?= $current_page == 'manager_dashboard.php' ? 'active' : '' ?>">
   Dashboard
</a>

<a href="employee_list.php"
   class="<?= $current_page == 'employee_list.php' ? 'active' : '' ?>">
   Employees
</a>

<a href="assign_task.php"
   class="<?= $current_page == 'assign_task.php' ? 'active' : '' ?>">
   Assign Task
</a>

<a href="manager_track_progress.php"
   class="<?= $current_page == 'manager_track_progress.php' ? 'active' : '' ?>">
   Track Progress
</a>

<a href="../logout.php">Logout</a>

</div>