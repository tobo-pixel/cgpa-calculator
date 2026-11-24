<?php
require 'database_connection.php';

$firstname = trim($_POST['firstname']);
if (empty($_POST['middlename'])){
    $middlename = null;
}
else{
    $middlename = trim($_POST['middlename']);
}
$lastname = trim($_POST['lastname']);
$username = trim($_POST['username']);
$password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

$sql = "INSERT INTO users(lastname, firstname, middlename, username, hashed_password) VALUES(?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssss", $lastname, $firstname, $middlename, $username, $password);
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