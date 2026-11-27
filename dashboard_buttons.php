<?php
$errors = [];
$success = [];
include 'edit_functions.php';
echo "erty";
if(isset($_POST['edit'])){
    echo "sxdx";
        $parts = explode(",",$_POST['edit']);
        $code = $parts[0];
        $units = $parts[1];
        $score = $parts[2]; 
        $user_id = $parts[3];
        $level = $parts[4];
        $semester = $parts[5];?>
    <dialog id="dialog">
        <form method="POST" action="">
            <label for="courseCode">Course Code: </label>
            <input type="text" id="courseCode" name="courseCode" value="<?php echo $code?>" oninput="checkChange()" required>
            <label for="units">Units: </label>
            <input type="number" id="units" name="units" min="0" value="<?php echo $units?>" oninput="checkChange()" required>
            <label for="score">Score(over 100): </label>
            <input type="number" id="score" name="score" min="0" max="100" value="<?php echo $score?>" oninput="checkChange()" required>
            <input type="hidden" name="orig_code" value="<?php echo $code ?>">
            <input type="hidden" name="orig_units" value="<?php echo $units ?>">
            <input type="hidden" name="orig_score" value="<?php echo $score ?>">
            <input type="hidden" name="user_id" value="<?php echo $user_id ?>">
            <input type="hidden" name="semester" value="<?php echo $semester ?>">
            <input type="hidden" name="level" value="<?php echo $level ?>">
            <button type="Submit" name="editbtn" id="editbtn" disabled>Edit</button>
        </form>
    </dialog>
    <script>  document.getElementById("dialog").showModal();</script>
    <script src="editbtn.js"></script>
<?php
}
if (isset($_POST['courseCode']) && isset($_POST['units']) && isset($_POST['score'])){
    echo "jhjj";
    if(($_POST['courseCode']) !== $_POST['orig_code']){
        echo "not working";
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
<script>
    <?php if(!empty($success)){ ?>
    alert("<?php echo implode(", ", $success) . " successfully edited"?>");
    <?php }
    if(!empty($errors)){ ?>
    alert("<?php echo implode(", ", $errors) . "could not be edited"?>");
    <?php } ?>
    window.location.href = 'dashboard.php';
</script>
    <?php
}?>