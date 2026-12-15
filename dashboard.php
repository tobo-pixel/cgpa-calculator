<?php session_start() ?>
<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Manage your courses, view your semester and level gpa, track your cgpa and simulate future academic results">
        <meta name="robots" content="noindex, nofollow">
        <title>My Academic Dashboard - CGPA calculator</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <?php 
    require 'auth_check.php';
    require 'navigation.php'; ?>
    <h1>Welcome <?php echo $_SESSION['username'] ?>,</h1>
    <?php
    $message = $_GET['message'] ?? "";
    $success = $_GET['success'] ?? "";
    require 'database_connection.php';
    $user_id = $_SESSION['user_id'];
    $current_level = "";
    $current_semester = "";
    $sqlfilter = "SELECT DISTINCT level FROM courses WHERE user_id=? 
    ORDER BY level";
    $stmtfilter = mysqli_prepare($conn,$sqlfilter);
    mysqli_stmt_bind_param($stmtfilter,"i",$user_id);
    mysqli_stmt_execute($stmtfilter);
    $resultfilter = mysqli_stmt_get_result($stmtfilter);
    $levels = [];
    while($row = mysqli_fetch_assoc($resultfilter)){
        $levels[] = $row['level'];
    }
        require 'grade.php';
        include 'gpa_logic.php';
        include 'class.php';?>
        <div class="cgpadisplay">
        <?php if(cgpa($user_id)[3] == 0){ ?>
        <div id="cgpa"><h2><?php echo "No Courses Added"?></h2></div>
        <?php  }
        elseif(cgpa($user_id)[0] == 0){ ?>
        <div id="cgpa"><h2><?php echo "No Scores Added"?></h2></div>
        <?php }
        else{
        $cgpa = cgpa($user_id)[2]?>
        <div id="cgpa"><h2><?php echo "Your CGPA<br><span id='largetext' data-value='" . $cgpa . "' class='showcgpaclass'>****</span>/5.0" ?><sup><button type='button' id='showcgpa'><img class='eyeimage' src='icons/eye-off.svg' alt='show cgpa'></button></sup></h2></div>
        <div class="divider">|<br>|</div>
        <div id="degree"><h2 class="showcgpaclass" data-value="<?php echo degree(cgpa($user_id)[2]) ?>">****</h2></div>
        <?php } ?>
        </div><br>
        <details class="filterdropdown">
        <summary class="filter-button">Filter  <img src="icons/funnel (1).svg"></summary>
        <form method="GET" action="">
        <label for="level">Level</label>
        <select name="level" id="level">
        <option value="">--Choose Level--</option>
        <?php foreach($levels as $level){ ?>
            <option value="<?php echo $level?>"><?php echo $level?></option>
        <?php
        }?>
        </select>
        <label for="semester">Semester</label>
        <select name="semester" id="semester">
        <option value="">--Choose Semester--</option>
        <option value="First">First</option>
        <option value="Second">Second</option>
        </select>
        <button type="submit" id="filterbutton">Filter</button>
        </form>
        </details>
        <?php 
        require 'filterlogic.php';
        if($message !== ""){ ?>
        <p class="errormessage"><?php echo $message ?></p>
        <?php }
        if($success !== ""){ ?>
        <p class="successmessage"><?php echo $success ?></p>
        <?php
        }
        if(isset($_SESSION['warning'])){?>
        <p class="warningmessage"><?php echo $_SESSION['warning'] ?></p>
        <?php
        unset($_SESSION['warning']);}
    while($row = mysqli_fetch_assoc($result)){
        if($row['level'] != $current_level || $row['semester']!= $current_semester){
            if($current_level !== "" && $current_semester !== ""){?>
                </tbody></table>
                </div>
                <?php $semester_cgpa = semester_gpa($user_id,$current_level,$current_semester) ?>
                <h3 class="purpletext" class="showcgpaclass">Semester GPA: <?php echo '<span class="showcgpaclass" data-value="' . $semester_cgpa . ' ">****</span>'?></h3>
                <?php  
                if($current_level !== $row['level']){
                    $level_cgpa = level_gpa($user_id,$current_level) ?>
                    <h3 class="purpletext"><?php echo $current_level . " Level GPA: " . '<span class="showcgpaclass" data-value=" ' . $level_cgpa . '" >****</span>'?></h3>
                <?php
                }
            }
            $formid = $row['level'] . "," . $row['semester']?>
            <form id="<?= $formid ?>" method="POST" action="dashboard_buttons.php">
            </form>
            <div class="semester-container">
            <table>
            <caption class="purpletext">
            <div class="caption"><h3><?php echo ($row['level'])." Level ".($row['semester'])." Semester" ?></h3><sup><button type='button' class='hidegrade'><img class='eyeimagegrade' src='icons/eye.svg' alt='hide grades'></button></sup>
            <button class="dashbutton" id="captionbutton" type="submit" name="edit_semester" value="<?php echo ($row['level']) . ',' . ($row['semester'])?>" form="<?= $formid ?>">Edit</button></div>
            </caption>
            <thead>
            <tr>
            <th>Course Code</th>
            <th>Units</th>
            <th>Score</th>
            <th>Grade</th>
            </tr>
            </thead>
            <tbody>
        <?php 
            $current_level = $row['level'];
            $current_semester = $row['semester'];
        }
    ?>
            <input type="hidden" name="code[]" value="<?php echo  htmlspecialchars($row['course_code'])?>" form="<?= $formid ?>">
            <input type="hidden" name="units[]" value="<?php echo  htmlspecialchars($row['units'])?>" form="<?= $formid ?>">
            <input type="hidden" name="score[]" value="<?php echo  htmlspecialchars($row['score'])?>" form="<?= $formid ?>">
            <tr>
                <td><?php echo htmlspecialchars($row['course_code']) ?></td>
                <td><?php echo htmlspecialchars($row['units']) ?></td>
                <td class="score" data-value="<?php echo htmlspecialchars($row['score']) ?>"><?php echo htmlspecialchars($row['score']) ?></td>
                <td class="score" data-value="<?php echo grade(htmlspecialchars($row['score'])) ?>"><?php echo grade(htmlspecialchars($row['score'])) ?></td>
                <?php 
                $courseCode =  htmlspecialchars($row['course_code']);
                $units = htmlspecialchars($row['units']);
                $score = htmlspecialchars($row['score']);?>
                <td class="buttonrow" ><form method="POST" action="dashboard_buttons.php"><button class="dashbutton" type="submit" name="edit" value="<?php echo $courseCode . "," . $units . "," . $score . "," . $user_id . "," . $current_level . "," . $current_semester?>" >Edit</button></form></td>
                <td class="buttonrow"><form method="POST" action="delete_course.php"><button class="dashbutton" type="submit" name="delete" value="<?php echo $courseCode . "," . $user_id . "," . $current_level . "," . $current_semester?>" onclick="return confirm('Are you sure you want to delete <?php echo $courseCode ?>?')">Delete</button></button></form></td>
            </tr>
    <?php
    }
    if($current_level !== ""){ ?>
        </tbody></table>
        </div>
        <?php 
        $semester_cgpa2 = semester_gpa($user_id,$current_level,$current_semester);
        $level_cgpa2 =  level_gpa($user_id,$current_level)?>
        <h3 class="purpletext">Semester GPA: <?php echo '<span class="showcgpaclass" data-value="' . $semester_cgpa2 . '">****</span>' ?></h3>
        <h3 class="purpletext"><?php echo $current_level . " Level GPA: " . '<span class="showcgpaclass" data-value="' . $level_cgpa2 . '">****</span>' ?></h3>
                <?php
        }
    ?>
    <script src="hidecgpa.js"></script>
    <script src="hidegrades.js"></script>
    </body>
</html>