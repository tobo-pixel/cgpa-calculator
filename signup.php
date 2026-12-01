<?php
require 'database_connection.php';
if(trim($_POST['password']) !== trim($_POST['confirmpassword'])){
$errmessage = "Passwords do not match";
header("Location: signuppage.php?errmessage=" . urlencode($errmessage));
exit();
}
$firstname = ucwords(strtolower(trim($_POST['firstname'])));
if (empty($_POST['middlename'])){
    $middlename = null;
}
else{
    $middlename = ucwords(strtolower(trim($_POST['middlename'])));
}
$lastname = ucwords(strtolower(trim($_POST['lastname'])));
$username = ucwords(strtolower(trim($_POST['username'])));
$password = password_hash(trim($_POST['password']), PASSWORD_DEFAULT);

$sqlselect = "SELECT username FROM users WHERE username=?";
$stmtselect = mysqli_prepare($conn, $sqlselect);
mysqli_stmt_bind_param($stmtselect,"s",$username);
mysqli_stmt_execute($stmtselect);
$resultselect = mysqli_stmt_get_result($stmtselect);
if(mysqli_num_rows($resultselect) == 0){
$sql = "INSERT INTO users(lastname, firstname, middlename, username, hashed_password) VALUES(?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "sssss", $lastname, $firstname, $middlename, $username, $password);
if(mysqli_stmt_execute($stmt)){
    $errmessage = "Account successfully created";
    header("Location: loginpage.php?success=". urlencode($errmessage));
    exit();
}
else{ 
    error_log("Couldn't Add User: " . mysqli_stmt_error($stmt));
    $errmessage = "Database error: couldn't add user";
    header("Location: signuppage.php?errmessage=" . urlencode($errmessage));
    exit();
    }
}
else{
    $errmessage = "This username already exists";
    header("Location: signuppage.php?errmessage=" . urlencode($errmessage));
}