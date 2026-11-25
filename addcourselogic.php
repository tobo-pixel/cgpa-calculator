<?php
require 'database_connection.php';
if (!empty($_GET['level']) && !empty($_GET['semester']) && isset($_GET['courses'])){
$_SESSION['level'] = $_GET['level'];
$_SESSION['semester'] = $_GET['semester'];
$_SESSION['courses'] = $_GET['courses'];
$input_received = true;
$level = $_SESSION['level'];
$semester = $_SESSION['semester'];
$courses = (int) strtoupper(trim($_SESSION['courses']));
$sql = "SELECT level, semester FROM courses WHERE user_id=?
ORDER BY level, semester";
$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$highest_level = 0;
$level_semester = [];
while($row = mysqli_fetch_assoc($result)){
    if($row['level'] > $highest_level){
        $highest_level = $row['level'];
        $level_semester[$row['semester']][] = $row['level'];
    }
    
}
$exists = false;
if ($semester == "Second"){
    if(empty($level_semester)){ 
        $message = "You must add first semester courses before adding second semester";?>
        <p><?php echo $message ?></p>
        <?php
        $input_received = false;
    }
    else{
    foreach($level_semester["First"] as $value){
        if($level == $value){
            $exists = true;
        }
    }
    if (!$exists){
        $message = "You must add first semester courses before adding second semester";?>
        <p><?php echo $message ?></p>
        <?php
        $input_received = false;
    }
    else{
        $diff = $level - $highest_level;
        if($diff >= 200){
            echo "<script>alert('You skipped some level(s)\nYour CGPA will only include the courses you've added, so add it when you can')</script>";
        }
    }
}
}
}