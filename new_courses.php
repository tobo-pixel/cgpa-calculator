<?php 
$input_received = false;
require 'addcourselogic.php';
$message = "";?>
<p><?php echo $message ?></p>
<?php
if (!$input_received){
?>
<form method="GET">
    <label for="level">Level: </label>
    <select name="level" id="level">
        <option value="">--Pick Level--</option>
        <option value="100">100 Level</option>
        <option value="200">200 Level</option>
        <option value="300">300 Level</option>
        <option value="400">400 Level</option>
        <option value="500">500 Level</option>
        <option value="600">600 Level</option>
    </select>
    <label for="semester">Semester: </label>
    <select name="semester" id="semester">
        <option value="">--Pick Semester--</option>
        <option value="First">First Semester</option>
        <option value="Second">Second</option>
    </select>
    <label for="courses">Number of Courses</label>
    <input name="courses" id="courses">
    <button type="submit">Submit</button>
</form>
<?php
}
else{?>
<form method="GET" action="">
    <?php for($n=0;$n<$courses;$n++){ ?>
        <label for="courseCode"><?php echo ($n+1) . ". "  ?>Course Code</label>
        <input type="text" id="courseCode" name="courseCode[]" required>
        <label for="units">Units</label>
        <input type="number" id="units" name="units[]" required>
        <label for="score">Score(over 100)</label>
        <input type="number" id="score" name="score[]" min="0" max="100">
<?php
    }?>
    <button type="submit">Add Courses</button>
</form>
<?php
}
if (isset($_GET['courseCode']) && isset($_GET['units'])){
    $empty =false;
    $duplicate = false;
    $courseCodes = $_GET['courseCode'];
    $units = $_GET['units'];
    $scores = $_GET['scores'];
    for($n=0;$n<count($courseCodes);$n++){
        if(empty(trim($courseCodes[$n])) || empty($units)){
            echo "Please fill all Course Codes and Units";
            $empty = true;
            break;
        }
        for($i=0;$i<count($courseCodes);$n++){
            if(trim($courseCodes[$n]) == trim($courseCodes[$i])){
                $duplicate = true;
                echo "Duplicate Course found: " . $courseCodes[$n]; 
            }
        }
    }
    if (!$empty && !$duplicate){
        $user_id = $_SESSION['user_id'];
        $sql = "INSERT INTO courses (user_id,course_code,units,score,level,semester) VALUES(?,?,?,?,?,?)";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($sql,"isidss",$user_id,$courseCode,$unit,$score,$level,$semester);
        for($n=0;$n<count($courseCodes);$n++){
            $courseCode = $courseCodes[$n];
            $unit = $units[$n];
            if($scores[$n] === "" || $scores[$n] === null){
                $score = null;
            }
            else{
                $score = (float) $scores[$n];
            }
            mysqli_stmt_execute($stmt);
        }
    }
}