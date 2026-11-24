<?php 
session_start();
function cgpa($user_id){
    require 'database_connection.php';
    $totalUnits = 0;
    $totalGP = 0;
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT units, score FROM courses WHERE user_id=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while($row = mysqli_fetch_assoc($result)) {
        if ($row['score'] === null){ continue; }
        else{
        if($row['score'] > 70){$gradePoint = 5;}
        elseif($row['score'] > 60){$gradePoint = 4;}
        elseif($row['score'] > 50){$gradePoint = 3;}
        elseif($row['score'] > 45){$gradePoint = 2;}
        elseif($row['score'] > 40){$gradePoint = 1;}
        else{$gradePoint = 0;}
        $totalUnits += $row['units'];
        $totalGP += $row['units'] * $gradePoint;
        }
    }
    $cgpa = $totalGP/$totalUnits;
    return "CGPA: " . (number_format($cgpa,2)) . "/5.0";
}
?>