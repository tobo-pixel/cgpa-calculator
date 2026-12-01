
<?php
$servername = "sql311.infinityfree.com";
$database_username = "if0_43253507";
$password = "Efedamian200";
$db_name = "if0_43253507_cgpa_app";

$conn = mysqli_connect($servername, $database_username, $password, $db_name);

if (!$conn) {
    die("Connection to database failed: " . mysqli_connect_error());
}
