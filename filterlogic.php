<?php
if(!empty($_GET['level']) && empty($_GET['semester'])){
$sql = "SELECT course_code, units, score, level, semester FROM courses WHERE user_id=? AND level = ? 
    ORDER BY level, semester";
$level = $_GET['level'];
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"is",$user_id,$level);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
}
elseif(!empty($_GET['level']) && !empty($_GET['semester'])){
$sql = "SELECT course_code, units, score, level, semester FROM courses WHERE user_id=? AND level = ? AND semester=? 
    ORDER BY level, semester";
$semester = $_GET['semester'];
$level = $_GET['level'];
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"iss",$user_id,$level,$semester);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if(mysqli_num_rows($result) === 0 ){
    $message = "No courses found for this level and semester";
    $sql = "SELECT course_code, units, score, level, semester FROM courses WHERE user_id=? 
    ORDER BY level, semester";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
}
}
else{
if((empty($_GET['level']) && !empty($_GET['semester']))){
    $message = "Choose a level";
}
$sql = "SELECT course_code, units, score, level, semester FROM courses WHERE user_id=? 
    ORDER BY level, semester";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
}