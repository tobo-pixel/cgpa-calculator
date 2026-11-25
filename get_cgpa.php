<?php
session_start();
include 'gpa_logic.php';
$user = $_SESSION['user_id'];
$result = cgpa($user);
echo $result[0] . "," . $result[1];