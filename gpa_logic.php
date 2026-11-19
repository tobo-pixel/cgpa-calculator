<?php 
if($_SERVER["REQUEST_METHOD"] == "POST"){
    $courses = $_POST["courseCode"];
    $units = $_POST["units"];
    $scores = $_POST["score"];
    $totalUnits = 0;
    $totalGP = 0;
    for($n=0;$n<count($courses);$n++){
        if($scores[$n] > 70){$gradePoint = 5;}
        elseif($scores[$n] > 60){$gradePoint = 4;}
        elseif($scores[$n] > 50){$gradePoint = 3;}
        elseif($scores[$n] > 45){$gradePoint = 2;}
        elseif($scores[$n] > 40){$gradePoint = 1;}
        else{$gradePoint = 0;}
        $totalUnits += $units[$n];
        $totalGP += $units[$n] * $gradePoint;
        }
    $cgpa = $totalGP/$totalUnits;
    echo "CGPA: " . (number_format($cgpa,2));
}
?>