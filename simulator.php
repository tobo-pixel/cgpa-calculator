<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Simulator</title>
</head>
<body>
<script src="addcourse.js"></script>
<?php 
session_start();
require 'auth_check.php';
require 'navigation.php';
include 'gpa_logic.php';
require 'class.php';
$user_id = $_SESSION['user_id'];
if(isset($_GET['courses'])){?>
    <div class="displaywrapper"><h2 class="cgpadisplaysimulator" id="displayCGPA">CGPA: <?php echo cgpa($user_id)[2] ?></h2></div>
    <?php
    $courses = (int) $_GET['courses']?>
    <form method="POST" action="" id="course_form">
        <div class="loopform">
    <?php for($n=0;$n<$courses;$n++){ ?>
    <div class="addcourseform">
        <h2 class="purpletext"><?php echo $n+1?></h2>
        <div class="formrow"><label for="units" class="formlabel">Units</label>
        <input type="number" id="units" class="units" name="units[]" min="0" required></div>
        <div class="formrow"><label for="score" class="formlabel">Score(over 100)</label>
        <input type="number" id="score" class="score" name="score[]" min="0" max="100"></div>
    </div>
<?php
    }?>
        </div>
</form>
<button type="button" onclick="addcourse()" class="extracoursebutton">+  Add Another Course</button>
<?php } 
else{?>
<form method="GET" action="">
    <div class="simulatorform">
    <label for="courses">Number of courses:</label>
    <input type="text" name="courses" id="courses" min="0" required>
    <button type="submit" class="submitbutton2">Submit</button></div>
</form>
<?php } ?>
    <script src="simulator.js"></script>
</body>