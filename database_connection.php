<?php
$servername = "localhost";
$database_username = "root";
$password = "";
$db_name = "cgpa_app";
$conn = mysqli_connect($servername,$database_username,$password,$db_name);

if(!$conn){
    die("Connection to database failed " . mysqli_connect_error());
}