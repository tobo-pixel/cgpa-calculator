<form method="GET" action="addcourselogic.php">
    <label for="level">Level: </label>
    <input name="level" id="level">
    <label for="semester">Semester: </label>
    <input name="semester" id="semester">
    <button type="submit">Submit</button>
</form>
<?php
require 'addcourselogic.php';
$message = "";
?>
<p><?php echo $message ?></p>
<?php
$highest_level = 0;
$level_semester = [];
while($row = mysqli_fetch_assoc($result)){
    if($row['level'] > $highest_level){
        $highest_level = $row['level'];
        $level_semester[$row['semester']] = $row['level'];
    }
    
}
$diff = $level - $highest_level;
if($diff >= 200){
    echo "<script>alert('You skipped some level(s)\nYour CGPA will only include the courses you've added, so add it when you can')</script>";
}
if ($semester == "Second" && ($level_semester["First"] == $level)){
    $message = "You must add first semester courses before adding second semester";
}
else{
    
}
