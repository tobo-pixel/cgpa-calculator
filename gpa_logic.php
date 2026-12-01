<?php 
function cgpa($user_id){
    require 'database_connection.php';
    $totalUnits = 0;
    $totalGP = 0;
    $sql = "SELECT units, score FROM courses WHERE user_id=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $courseCount = 0;
    while($row = mysqli_fetch_assoc($result)) {
        $courseCount++;
        if ($row['score'] === null){ continue; }
        else{
        if($row['score'] >= 70){$gradePoint = 5;}
        elseif($row['score'] >= 60){$gradePoint = 4;}
        elseif($row['score'] >= 50){$gradePoint = 3;}
        elseif($row['score'] >= 45){$gradePoint = 2;}
        elseif($row['score'] >= 40){$gradePoint = 1;}
        else{$gradePoint = 0;}
        $totalUnits += $row['units'];
        $totalGP += $row['units'] * $gradePoint;
        }
    }
    if($totalUnits <= 0 ){
        return [0,0,0.00,$courseCount];
    }
    $cgpa = $totalGP/$totalUnits;
    $cgpa = number_format($cgpa,2);
    return [$totalUnits, $totalGP, $cgpa,$courseCount];
}
function semester_gpa($user_id, $level, $semester){
    require 'database_connection.php';
    $totalUnits = 0;
    $totalGP = 0;
    $sql = "SELECT units, score FROM courses WHERE user_id=? AND level=? AND semester=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"iss",$user_id,$level,$semester);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while($row = mysqli_fetch_assoc($result)) {
        if ($row['score'] === null){ continue; }
        else{
        if($row['score'] >= 70){$gradePoint = 5;}
        elseif($row['score'] >= 60){$gradePoint = 4;}
        elseif($row['score'] >= 50){$gradePoint = 3;}
        elseif($row['score'] >= 45){$gradePoint = 2;}
        elseif($row['score'] >= 40){$gradePoint = 1;}
        else{$gradePoint = 0;}
        $totalUnits += $row['units'];
        $totalGP += $row['units'] * $gradePoint;
        }
    }
    if($totalUnits<=0){
        return "No Scores Yet";
    }
    $gpa = $totalGP/$totalUnits;
    $gpa = number_format($gpa,2);
    return $gpa;
}

function level_gpa($user_id, $level){
    require 'database_connection.php';
    $totalUnits = 0;
    $totalGP = 0;
    $sql = "SELECT units, score FROM courses WHERE user_id=? AND level=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"is",$user_id,$level);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    while($row = mysqli_fetch_assoc($result)) {
        if ($row['score'] === null){ continue; }
        else{
        if($row['score'] >= 70){$gradePoint = 5;}
        elseif($row['score'] >= 60){$gradePoint = 4;}
        elseif($row['score'] >= 50){$gradePoint = 3;}
        elseif($row['score'] >= 45){$gradePoint = 2;}
        elseif($row['score'] >= 40){$gradePoint = 1;}
        else{$gradePoint = 0;}
        $totalUnits += $row['units'];
        $totalGP += $row['units'] * $gradePoint;
        }
    }
    if($totalUnits<=0){
        return "No scores yet";
    }
    $gpa = $totalGP/$totalUnits;
    $gpa = number_format($gpa,2);
    return $gpa;
}
?>