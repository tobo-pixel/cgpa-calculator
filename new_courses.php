<?php 
session_start();
require 'navigation.php';
require 'database_connection.php';
$input_received = false;
$duplicate = null;
require 'addcourselogic.php';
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
                echo $row['course_code'] . " already exists for ". $row['semester'] ." Semester";
                $duplicate = true;
                $duplicate_row[] = $row['course_id'];
            }
        }
        for($i=0;$i<count($courseCodes);$i++){
            if(strtoupper(trim($courseCodes[$n])) == strtoupper(trim($courseCodes[$i])) && ($n !== $i)){
                if(in_array($n,$duplicate_index)){
                    continue;
                }
                $duplicate = true;
                echo "Duplicate Course: " . strtoupper(trim($courseCodes[$n])); 
                $duplicate_index[] = $i;?>
                <br>
                <?php
            }
        }
    }
    if (!$empty && !$duplicate){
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
            mysqli_stmt_execute($stmt);
        }
        require 'gpa_logic.php';
        echo cgpa($user_id);?>
        <script>alert("<?php echo cgpa($user_id) ?>")</script>
    <?php }
    $input_received = false;
}
if (!$input_received && !$duplicate){
?>
<form method="GET" action="">
    <label for="level">Level: </label>
    <select name="level" id="level" required>
        <option value="">--Pick Level--</option>
        <option value="100">100 Level</option>
        <option value="200">200 Level</option>
        <option value="300">300 Level</option>
        <option value="400">400 Level</option>
        <option value="500">500 Level</option>
        <option value="600">600 Level</option>
    </select>
    <label for="semester">Semester: </label>
    <select name="semester" id="semester" required>
        <option value="">--Pick Semester--</option>
        <option value="First">First Semester</option>
        <option value="Second">Second Semester</option>
    </select>
    <label for="courses">Number of Courses</label>
    <input type="number" name="courses" id="courses" required>
    <button type="submit">Submit</button>
</form>
<?php
}
else{?>
<form method="POST" action="">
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