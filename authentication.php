<?php
session_start();

require 'database_connection.php';

$username = $_POST["username"];
$password = password_hash($_POST["password"], PASSWORD_DEFAULT);

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt,"s",$username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
if($user){
    if(password_verify($password, $user['hashed_password'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = $user['fullname'];
        $_SESSION['user_id'] = $user['user_id'];
        header("Location: dashboard.php");
        exit();
    }
    else{
        $message = "Wrong Password";
        header("Location: loginpage.php?message=" . urlencode($message));
        exit();
        }
}
else{
    $message = "User not found";
    header("Location: loginpage.php?message=" . urlencode($message));
    exit();
}
