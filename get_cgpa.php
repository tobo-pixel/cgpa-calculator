<?php
session_start();
require 'auth_check.php';
include 'gpa_logic.php';
$user = $_SESSION['user_id'];
$result = cgpa($user);
echo $result[0] . "," . $result[1] . ","  . $result[2];