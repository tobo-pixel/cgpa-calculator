<?php session_start() ?>
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Edit Course - CGPA Calculator</title>
</head>
<?php
require 'auth_check.php';
$errors = [];
$success = [];
include 'edit_functions.php';
$negativemessage = "";
$showdialog = false;
$showseconddialog = false;
$duplicate_code = false;
echo "ertydertyrtyu";
if(isset($_POST['edit'])){
    $parts = explode(",",$_POST['edit']);
    $code = $parts[0];
    $units = $parts[1];
    $score = $parts[2]; 
    $user_id = $parts[3];
    $level = $parts[4];
    $semester = $parts[5];
    $showdialog = true;
}
elseif(isset($_POST['edit_semester'])){
    $parts = explode(",",$_POST['edit_semester']);
    $level = $parts[0];
    $semester = $parts[1];
    $course_codes = $_POST['code'];
    $units = $_POST['units'];
    $scores = $_POST['score'];
    $user_id = $_SESSION['user_id'];
    print_r($course_codes);
    $showseconddialog = true;
}
if(isset($_POST['orig_code'])){
    $code = $_POST['orig_code'];
    $units = $_POST['orig_unit'];
    $score = $_POST['orig_score']; 
    $user_id = $_POST['user_id'];
    $level = $_POST['level'];
    $semester = $_POST['semester'];
    $showdialog = true;
}
if (isset($_POST['editbtn'])){
    $score = $_POST['score'];
    $courseCode = $_POST['courseCode'];
    $units = $_POST['units'];
    $user_id = $_SESSION['user_id'];
    $orig_code = $_POST['orig_code'];
    $semester = $_POST['semester'];
    $level = $_POST['level'];
    if($score === ""){$score = null;}
    if($units < 0 || $score < 0){
        $negativemessage = "Units and Score can't be negative";
        $showdialog = true;
    }
    else{
    if(($courseCode) !== $orig_code){
        $messagearr = explode(",",editCode($courseCode,$user_id,$orig_code,$semester,$level));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        elseif($messagearr[0] === "Fail"){
            $errors[] = $messagearr[1];
        }
        else{
            $negativemessage = $messagearr[0];
            $showdialog = true;            
            $duplicate_code = true;        
            }
    }
    if(($units) !== $_POST['orig_unit']){
        if(!$duplicate_code){
        $messagearr = explode(",",editUnit($units,$courseCode,$user_id,$semester,$level));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
        }
        }
    }
    if(($score) !== $_POST['orig_score']){
        if(!$duplicate_code){
        $messagearr = explode(",",editScore($score,$courseCode,$user_id,$semester,$level));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
        }
        }
    }?>
    <?php if(!empty($success)){ 
    $message = implode(", ", $success) . " successfully edited";
    echo $score;
    echo $_POST['orig_score'];
    echo $orig_code;
    echo $_POST['orig_unit'];
    header("Location: dashboard.php?success=" . urlencode($message));
    exit();
    }
    if(!empty($errors)){
    $message = implode(", ", $errors) . " could not be edited";
    header("Location: dashboard.php?message=" . urlencode($message));
    exit();
}
}
}
if(isset($_POST['semestereditbtn'])){
    $codes = $_POST['courseCode'];
    $units = $_POST['units'];
    $scores = $_POST['score'];
    $user_id = $_SESSION['user_id'];
    $level = $_POST['level'];
    $semester = $_POST['semester'];
    $duplicate_code = false;
    for($i=0;$i<count($codes);$i++){
    $code = $codes[$i];
    $unit = $units[$i];
    $score = $scores[$i];
    $orig_code = $_POST['orig_codes'];
    $orig_units = $_POST['orig_units'];
    $orig_score = $_POST['orig_scores'];
    if($score === ""){$score = null;}
    if($unit < 0 || $score < 0){
        $negativemessage = "Units and Score can't be negative";
        $showseconddialog = true;
    }
    else{
    if($codes[$i] !== $orig_code[$i]){
        $messagearr = explode(",",editCode($code,$user_id,$orig_code[$i],$semester,$level));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        elseif($messagearr[0] === "Fail"){
            $errors[] = $messagearr[1];
        }
        else{
            $negativemessage = $messagearr[0];
            echo $messagearr[0];
            $showseconddialog = true;   
            echo $showseconddialog;         
            $duplicate_code = true;        
            }
    }
    if($unit !== $orig_units[$i]){
        if(!$duplicate_code){
        $messagearr = explode(",",editUnit($unit,$code,$user_id,$semester,$level));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
        }
        }
    }
    if($score !== $orig_score[$i]){
        if(!$duplicate_code){
        $messagearr = explode(",",editScore($score,$code,$user_id,$semester,$level));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
        }
        }
    }?>
    <?php if(!empty($success)){ 
    $message = implode(", ", $success) . " successfully edited";
    header("Location: dashboard.php?success=" . urlencode($message));
    exit();
    }
    if(!empty($errors)){
    $message = implode(", ", $errors) . "could not be edited";
    header("Location: dashboard.php?success=" . urlencode($message));
    exit();
}
    }
}
}
echo "before first dialog";
if($showdialog){?>
    <dialog id="dialog">
        <div class="editwrapper">
        <?php if($negativemessage !== ""){ ?>
        <p class="errormessage"><?php echo $negativemessage ?></p>
        <?php } ?>
        <form method="POST" action="">
            <div class="formrow"><label for="courseCode" class="formlabel">Course Code: </label>
            <input type="text" id="courseCode" name="courseCode" value="<?php echo $code?>" oninput="checkChange()" required></div>
            <div class="formrow"><label for="units" class="formlabel">Units: </label>
            <input type="number" id="units" name="units" value="<?php echo $units?>" oninput="checkChange()" required></div>
            <div class="formrow"><label for="score" class="formlabel">Score: </label>
            <input type="number" id="score" name="score" max="100" value="<?php echo $score?>" oninput="checkChange()"></div>
            <input type="hidden" name="orig_code" value="<?php echo $code ?>">
            <input type="hidden" name="orig_unit" value="<?php echo $units ?>">
            <input type="hidden" name="orig_score" value="<?php echo $score ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
            <input type="hidden" name="semester" value="<?php echo $semester ?>">
            <input type="hidden" name="level" value="<?php echo $level ?>">
            <button type="Submit" name="editbtn" id="editbtn" class="editsubmitbutton" disabled>Edit</button>
        </form>
        <form method="GET" action="dashboard.php">
            <button type="submit" class="editsubmitbutton">Back to dashboard</button>
        </form>
        </div>
    </dialog>
    <?php }
echo $showseconddialog;
echo "sssdd";
if($showseconddialog){ 
    echo "here s well";?>
    <dialog id="dialog2">
        <div class="editwrapper">
        <?php if($negativemessage !== ""){ ?>
        <p class="errormessage"><?php echo $negativemessage ?></p>
        <?php } ?>
        <form method="POST" action="">
            <?php for($i=0;$i<count($course_codes);$i++){ ?>
            <div class="formrow"><label for="courseCode" class="formlabel">Course Code: </label>
            <input type="text" id="courseCode" name="courseCode[]" class="semesterCode" value="<?php echo $course_codes[$i]?>" oninput="checkSemesterChange()" required></div>
            <div class="formrow"><label for="units" class="formlabel">Units: </label>
            <input type="number" id="units" name="units[]" class="semesterUnit" value="<?php echo $units[$i]?>" oninput="checkSemesterChange()" required></div>
            <div class="formrow"><label for="score" class="formlabel">Score: </label>
            <input type="number" id="score" name="score[]" max="100" class="semesterScore" value="<?php echo $scores[$i]?>" oninput="checkSemesterChange()"></div>
            <input type="hidden" name="orig_codes[]" value="<?php echo $course_codes[$i] ?>">
            <input type="hidden" name="orig_units[]" value="<?php echo $units[$i] ?>">
            <input type="hidden" name="orig_scores[]" value="<?php echo $scores[$i] ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
            <input type="hidden" name="semester" value="<?php echo $semester ?>">
            <input type="hidden" name="level" value="<?php echo $level ?>"><br><br>
            <?php } ?>
            <button type="Submit" name="semestereditbtn" id="semestereditbtn" class="editsubmitbutton" disabled>Edit</button>
        </form>
        <form method="GET" action="dashboard.php">
            <button type="submit" class="editsubmitbutton">Back to dashboard</button>
        </form>
        </div>
    </dialog>
<?php } ?>
    <script>
    if(document.getElementById("dialog")){
    document.getElementById("dialog").showModal();}
    if(document.getElementById("dialog2")){
    document.getElementById("dialog2").showModal();}
    </script>
    <script src="editbtn.js"></script>
    <script src="semestereditbtn.js"></script>