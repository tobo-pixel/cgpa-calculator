<?php
if(!(isset($_SESSION['username']))){
    $message = "Please Login to Continue";
    header("Location: loginpage.php?message=" . urlencode($message));
    exit();
}