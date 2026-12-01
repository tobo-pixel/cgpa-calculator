<?php
session_start();

require 'database_connection.php';

$username = ucwords(strtolower(trim($_POST["username"])));
$password = trim($_POST["password"]);

$sql = "SELECT * FROM users WHERE username = ?";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt,"s",$username);
mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
if($user){
    if(password_verify($password, $user['hashed_password'])){
        $_SESSION['username'] = $user['username'];
        $_SESSION['fullname'] = trim($user['lastname'] . " " . $user['firstname'] . " " . $user['middlename']);
        $_SESSION['user_id'] = $user['user_id'];
        header("Location: dashboard.php");
        exit();
    }
    else{
        $message = "Invalid username or password";
        header("Location: loginpage.php?message=" . urlencode($message));
        exit();
        }
}
else{
    $message = "Invalid username or password";
    header("Location: loginpage.php?message=" . urlencode($message));
    exit();
}
