<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Grade Simulator - CGPA Calculator</title>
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
$valid = false;
$message = "";
$errmessage = "";
if(isset($_GET['courses'])){
    if($_GET['courses'] > 20){
    $message = "You can only add max 20 courses at a time";
    $valid = false;}
    else{
    $valid = true;?>
    <div class="displaywrapper"><h2 class="cgpadisplaysimulator" id="displayCGPA">CGPA: <?php echo number_format(cgpa($user_id)[2],2) ?></h2></div>
    <?php
    $courses = (int) $_GET['courses']?>
    <form method="POST" action="" id="course_form">
        <div class="loopform">
    <?php for($n=0;$n<$courses;$n++){ ?>
    <div class="addcourseform">
        <h2 class="purpletext"><?php echo $n+1?></h2>
        <div class="formrow"><label for="units" class="formlabel">Units</label>
        <input type="number" id="units" class="units" name="units[]" min="0" required></div>
        <div class="formrow"><label for="score" class="formlabel">Score</label>
        <input type="number" id="score" class="score" name="score[]" min="0" max="100"></div>
    </div>
<?php
    }?>
        </div>
</form>
<div class="errorbuttonwrapper">
<p class="errormessage" id="errmessage"><?php echo $errmessage ?></p>
<button type="button" onclick="addcourse()" class="extracoursebutton">+  Add Another Course</button></div>
<?php } }
if(!isset($_GET['submitcourse']) || !$valid){?>
<form method="GET" action="">
    <div class="simulatorform">
    <?php if($message != ""){ ?>
    <p class="errormessage"><?php echo $message ?></p>
    <?php } ?>
    <label for="courses">Number of courses:</label>
    <input type="text" name="courses" id="courses" min="0" max="20" required>
    <button type="submit" class="submitbutton2" name="submitcourse">Submit</button></div>
</form>
<?php } ?>
    <script src="simulator.js"></script>
</body>