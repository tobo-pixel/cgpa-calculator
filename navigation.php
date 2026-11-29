<?php $current = basename($_SERVER['PHP_SELF']) ?>
<div class="navmenu">
<img src="logo.png" id="logo">
<nav>
    <a href="dashboard.php" class="<?php echo $current === 'dashboard.php' ? 'active': '' ;?>">Home</a>
    <a href="new_courses.php" class="<?php echo $current === 'new_courses.php' ? 'active': '' ;?>">Add Courses</a>
    <a href="simulator.php" class="<?php echo $current === 'simulator.php' ? 'active': '' ;?>">Grade Simulator</a>
    <a href="logout.php">Log out</a>
</nav>
</div>