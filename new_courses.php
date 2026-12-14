<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Add Course - CGPA Calculator</title>
</head>
<?php 
session_start();
require 'auth_check.php';
require 'navigation.php';
require 'database_connection.php';
$inputs_received = false;
$duplicate = null;
$errmessage = "";
require 'addcourselogic.php';
if(isset($_GET['level']) && isset($_GET['semester']) && isset($_GET['courses']) && isset($_GET['formbutton'])){
    if($_GET['courses'] < 0){$errmessage = "Only positive numbers allowed";}
    elseif($_GET['courses'] > 15){$errmessage = "You can only add max 15 courses at once";}
    else{
    $inputs_received = true;}
}
if (isset($_POST['courseCode']) && isset($_POST['units'])){
    $empty =false;
    $duplicate = false;
    $duplicate_index = [];
    $duplicate_row = [];
    $courseCodes = $_POST['courseCode'];
    for($n=0;$n<count($courseCodes);$n++){
        $courseCodes[$n] = strtoupper(trim($courseCodes[$n]));
    }
    $units = $_POST['units'];
    $scores = $_POST['score'];
    $sql = "SELECT course_code, level, semester, course_id from courses WHERE user_id=? AND level=? AND semester=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"iss",$user_id,$level,$semester);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $rows = [];
    while($row = mysqli_fetch_assoc($result)){
        $rows[] = $row;
    }
    for($n=0;$n<count($courseCodes);$n++){
        if(empty(trim($courseCodes[$n])) || empty($units)){
            echo "Please fill all Course Codes and Units";
            $empty = true;
            break;
        }
        foreach($rows as $row){
            if($level == $row['level'] && $semester == $row['semester'] && $courseCodes[$n] == $row['course_code'] ){
                if(in_array($row['course_id'],$duplicate_row)){
                    continue;
                }
                ?><p class="errormessage"><?php echo $row['course_code'] . " already exists for ". $row['semester'] ." Semester"?></p>
                <?php
                $duplicate = true;
                $duplicate_row[] = $row['course_id'];
            }
        }
        for($i=0;$i<count($courseCodes);$i++){
            if(strtoupper(trim($courseCodes[$n])) == strtoupper(trim($courseCodes[$i])) && ($n !== $i)){
                if(in_array($n,$duplicate_index)){
                    continue;
                }
                $duplicate = true;?>
                <p class="errormessage"><?php echo "Duplicate Course: " . strtoupper(trim($courseCodes[$n]));?></p><?php 
                $duplicate_index[] = $i;?>
                <br>
                <?php
            }
        }
    }
    if (!$empty && !$duplicate){
        $success = true;
        $user_id = $_SESSION['user_id'];
        $sql = "INSERT INTO courses (user_id,course_code,units,score,level,semester) VALUES(?,?,?,?,?,?)";
        $stmt = mysqli_prepare($conn,$sql);
        mysqli_stmt_bind_param($stmt,"isidss",$user_id,$courseCode,$unit,$score,$level,$semester);
        for($n=0;$n<count($courseCodes);$n++){
            $courseCode = $courseCodes[$n];
            $unit = $units[$n];
            if($scores[$n] === "" || $scores[$n] === null){
                $score = null;
            }
            else{
                $score = (float) $scores[$n];
            }
            if($unit < 0 || $score < 0){
            echo "<p class='errormessage'>Can't have negative scores or units</p>";
            $success = false;
            break;
            }
            else{
            mysqli_stmt_execute($stmt);}
        }
        if($success){
        require 'gpa_logic.php';
        echo $_SESSION['warning'];
        $inputs_received = false;
        $success = "Courses successfully added";
        header("Location: dashboard.php?success=" . urlencode($success));
        exit();
    }
        }
}
if (!$duplicate && !$inputs_received){
?>
<form method="GET" action="" class="courseform">
    <div class="ncourses">
    <?php if($errmessage !== ""){ ?>
    <p class="errormessage"><?php echo $errmessage ?></p><?php } ?>
    <div class="formrow"><label class="formlabel" for="level">Level: </label>
    <select name="level" id="level" required>
        <option value="">--Pick Level--</option>
        <option value="100">100 Level</option>
        <option value="200">200 Level</option>
        <option value="300">300 Level</option>
        <option value="400">400 Level</option>
        <option value="500">500 Level</option>
        <option value="600">600 Level</option>
    </select></div>
    <div class="formrow"><label class="formlabel" for="semester">Semester: </label>
    <select name="semester" id="semester" required>
        <option value="">--Pick Semester--</option>
        <option value="First">First Semester</option>
        <option value="Second">Second Semester</option>
    </select></div>
    <div class="formrow"><label class="formlabel" for="courses">Number of Courses:</label>
    <input type="number" name="courses" id="courses" required min="0" max="15"></div>
    <button type="submit" class="submitbutton" name="formbutton">Submit</button>
</div>
</form>
<?php
$duplicate = true;
}
else{?>
<form method="POST" action="" class="addcourse">
    <div class="loopform">
    <?php for($n=0;$n<$courses;$n++){ ?>
    <div class="addcourseform">
        <h2 class="purpletext"><?php echo $n+1?></h2>
        <div class="formrow"><label class="formlabel" for="courseCode">Course Code</label>
        <input type="text" id="courseCode" name="courseCode[]" required></div>
        <div class="formrow"><label class="formlabel" for="units">Units</label>
        <input type="number" id="units" name="units[]"  min="0" required></div>
        <div class="formrow"><label class="formlabel" for="score">Score(over 100)</label>
        <input type="number" id="score" name="score[]"  min="0" max="100"></div>
    </div>
<?php
    }?>
    </div>
    <br>
    <button type="submit" class="submitbutton">Add Courses</button>
</form>
<?php
}