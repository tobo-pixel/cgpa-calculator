<body>
<script src="addcourse.js"></script>
<?php 
session_start();
require 'navigation.php';
include 'gpa_logic.php';
$user_id = $_SESSION['user_id'];
if(isset($_GET['courses'])){
    $courses = (int) $_GET['courses']?>
    <form method="POST" action="" id="course_form">
    <?php for($n=0;$n<$courses;$n++){ ?>
        <label for="units"><?php echo ($n+1) .". " ?>Units</label>
        <input type="number" id="units" class="units" name="units[]" min="0" required>
        <label for="score">Score(over 100)</label>
        <input type="number" id="score" class="score" name="score[]" min="0" max="100">
<?php
    }?>
</form>
<button type="button" onclick="addcourse()">+Add Another Course</button>
<p id="displayCGPA">Current CGPA: <?php echo cgpa($user_id)[2] ?></p>
<?php } 
else{?>
<form method="GET" action="">
    <label for="courses">Number of courses</label>
    <input type="text" name="courses" id="courses" min="0" required>
    <button type="submit">Submit</button>
</form>
<?php } ?>
    <script src="simulator.js"></script>
</body>