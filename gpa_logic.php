<?php 
function cgpa($user_id){
    $totalUnits = 0;
    $totalGP = 0;
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT units, score WHERE user_id=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"id",$user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    for($row = mysqli_fetch_assoc($result)) {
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
    echo "CGPA: " . (number_format($cgpa,2)) . "/5.0";
}
?>