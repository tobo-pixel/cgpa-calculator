<?php
require 'database_connection.php';
$level = $_GET['level'];
$semester = $_GET['semester'];
$sql = "SELECT level, semester FROM courses WHERE user_id=?
ORDER BY level, semester";
$user_id = $_SESSION['user_id'];
$stmt = mysqli_prepare($conn,$sql);
mysqli_stmt_bind_param($stmt,"i",$user_id);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);