<?php
require 'database_connection';

$fullname = $_POST['fullname'];
$username = $_POST['username'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users(fullname, username, hashed_password) VALUES(?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sss", $fullname, $username, $password);
if(mysqli_stmt_execute($stmt)){
    $errmessage = "Account successfully created";
    header("Location: loginpage.php?errmessage". urlencode($errmessage));
    exit();
}
else{ 
    $errmessage = "Error: " . mysqli_stmt_error($stmt);
    header("Location: signuppage.php?errmessage=" . urlencode($errmessage));
    exit();
    }

mysqli_stmt_close($stmt);
mysqli_close($conn);