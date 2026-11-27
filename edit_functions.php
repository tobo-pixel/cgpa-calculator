<?php
function editCode($code,$user_id,$semester,$level){
require 'database_connection.php';
$sql = "UPDATE courses SET course_code = ? WHERE user_id=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"siss",$code,$user_id,$level,$semester);
mysqli_stmt_execute($stmt);
if(mysqli_stmt_execute($stmt)){
    return "Success,Course Code"?>
    <?php
    }
else{ 
    error_log("Course Code Edit failed: " . mysqli_stmt_error($stmt));
    return "Fail,Course Code"?>
    <?php
    }
}
function editUnit($unit,$code,$user_id,$semester,$level){
require 'database_connection.php';
$sql = "UPDATE courses SET units = ? WHERE user_id=? AND course_code=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"iisss",$unit,$user_id,$code,$level,$semester);
mysqli_stmt_execute($stmt);
if(mysqli_stmt_execute($stmt)){
    return "Success,Units"?>
    <?php
    }
else{ 
    error_log("Units Edit failed: " . mysqli_stmt_error($stmt));
    return "Fail,Units"?>
    <?php
    }
}
function editScore($score,$code,$user_id,$semester,$level){
require 'database_connection.php';
$sql = "UPDATE courses SET score = ? WHERE user_id=? AND course_code=? AND level=? AND semester=?";
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"disss",$score,$user_id,$code,$level,$semester);
mysqli_stmt_execute($stmt);
if(mysqli_stmt_execute($stmt)){
    return "Success,Score"?>
    <?php }
else{ 
    error_log("Score Edit failed: " . mysqli_stmt_error($stmt));
    return "Fail,Score"?>
    <?php
    }
}