<?php
if(!(isset($_SESSION['user_id']))){
    $message = "Please Login to Continue";
    header("Location: loginpage.php?message=" . urlencode($message));
    exit();
}