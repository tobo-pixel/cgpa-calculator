<head>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="style.css">
    <title>Edit Course</title>
</head>
<?php
$errors = [];
$success = [];
include 'edit_functions.php';
$negativemessage = "";
$showdialog = false;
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
elseif(isset($_POST['orig_code'])){
    $code = $_POST['orig_code'];
    $units = $_POST['orig_units'];
    $score = $_POST['orig_score']; 
    $user_id = $_POST['user_id'];
    $level = $_POST['level'];
    $semester = $_POST['semester'];
    $showdialog = true;
}
if (isset($_POST['courseCode']) && isset($_POST['units']) && isset($_POST['score'])){
    if($_POST['score'] === ""){$_POST['score'] = null;}
    if($_POST['units'] < 0 || $_POST['score'] < 0){
        $negativemessage = "Units and Score can't be negative";
        $showdialog = true;
    }
    else{
    if(($_POST['courseCode']) !== $_POST['orig_code']){
        $messagearr = explode(",",editCode($_POST['courseCode'],$_POST['user_id'],$_POST['semester'],$_POST['level']));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
        }
    }
    if(($_POST['units']) !== $_POST['orig_units']){
        $messagearr = explode(",",editUnit($_POST['units'],$_POST['courseCode'],$_POST['user_id'],$_POST['semester'],$_POST['level']));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
        }
    }
    if(($_POST['score']) !== $_POST['orig_score']){
        $messagearr = explode(",",editScore($_POST['score'],$_POST['courseCode'],$_POST['user_id'],$_POST['semester'],$_POST['level']));
        if($messagearr[0] === "Success"){
        $success[] = $messagearr[1];
        }
        else{
            $errors[] = $messagearr[1];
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
            <div class="formrow"><label for="score" class="formlabel">Score(over 100): </label>
            <input type="number" id="score" name="score" max="100" value="<?php echo $score?>" oninput="checkChange()"></div>
            <input type="hidden" name="orig_code" value="<?php echo $code ?>">
            <input type="hidden" name="orig_units" value="<?php echo $units ?>">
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
    <script>  document.getElementById("dialog").showModal();</script>
    <script src="editbtn.js"></script>
<?php
}