<?php 
function editCode($code,$user_id,$oldcode,$semester,$level){
require 'database_connection.php';
$sql = "SELECT course_code FROM courses WHERE user_id=? AND course_code=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"isss",$user_id,$code,$level,$semester);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
if(mysqli_num_rows($result) === 0){
$sql = "UPDATE courses SET course_code = ? WHERE user_id=? AND course_code=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"sisss",$code,$user_id,$oldcode,$level,$semester);
if(mysqli_stmt_execute($stmt)){
    return "Success, Course code";
    }
else{ 
    error_log("Course Code Edit failed: " . mysqli_stmt_error($stmt));
    return "Fail,Course Code";
    }
}
else{
    return $code . " already exists for this semester,Fail";
}
}
function editUnit($unit,$code,$user_id,$semester,$level){
require 'database_connection.php';
$sql = "UPDATE courses SET units = ? WHERE user_id=? AND course_code=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"iisss",$unit,$user_id,$code,$level,$semester);
mysqli_stmt_execute($stmt);
if(mysqli_stmt_execute($stmt)){
    return "Success,Units";
    }
else{ 
    error_log("Units Edit failed: " . mysqli_stmt_error($stmt));
    return "Fail,Units";
    }
}
function editScore($score,$code,$user_id,$semester,$level){
require 'database_connection.php';
if($score === ""){
    $score = null;
}
$sql = "UPDATE courses SET score = ? WHERE user_id=? AND course_code=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"disss",$score,$user_id,$code,$level,$semester);
mysqli_stmt_execute($stmt);
if(mysqli_stmt_execute($stmt)){
    return "Success,Score";
    }
else{ 
    error_log("Score Edit failed: " . mysqli_stmt_error($stmt));
    return "Fail,Score";
    }
}