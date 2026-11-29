<?php session_start() ?>
<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Homepage</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <header>Logged in as <?php echo $_SESSION['fullname'] ?></header>
    <hr>
    <?php require 'navigation.php'; ?>
    <h1>Welcome <?php echo $_SESSION['username'] ?></h1>
    <?php
    $message = "";
    if(!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || !isset($_SESSION['fullname'])){
        $message = "Please Login first";
        header("Location: loginpage.php?message=".urlencode($message));
        exit();
    }
    require 'database_connection.php';?>
    <?php
    $user_id = $_SESSION['user_id'];
    require 'filterlogic.php';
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
    ?>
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
    <button type="submit">Filter</button>
    </form>
    <p><?php echo $message ?></p>
    <?php
    if(mysqli_num_rows($result) == 0){
        echo "No Courses added yet";
    }
    else{
        require 'grade.php';
        include 'gpa_logic.php';
        include 'class.php';?>
        <h2><?php echo "CGPA: " . cgpa($user_id)[2] ?></h2>
        <h3><?php echo degree(cgpa($user_id)[2]) ?></h3>
        <?php
    while($row = mysqli_fetch_assoc($result)){
        if($row['level'] != $current_level || $row['semester']!= $current_semester){
            if($current_level !== "" && $current_semester !== ""){?>
                </tbody></table>
                <h3>Semester GPA: <?php echo semester_gpa($user_id,$current_level,$current_semester) ?></h3>
                <?php 
                if($current_level !== $row['level']){?>
                    <h3><?php echo $current_level . " Level GPA: " . level_gpa($user_id,$current_level) ?></h3>
                <?php
                }
            }?>
            <table>
            <caption><h3><?php echo ($row['level'])." Level ".($row['semester'])." Semester" ?></h3></caption>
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
            <tr>
                <td><?php echo htmlspecialchars($row['course_code']) ?></td>
                <td><?php echo htmlspecialchars($row['units']) ?></td>
                <td><?php echo htmlspecialchars($row['score']) ?></td>
                <td><?php echo grade(htmlspecialchars($row['score'])) ?></td>
                <?php 
                $courseCode =  htmlspecialchars($row['course_code']);
                $units = htmlspecialchars($row['units']);
                $score = htmlspecialchars($row['score']);?>
                <td><form method="POST" action="dashboard_buttons.php"><button type="submit" name="edit" value="<?php echo $courseCode . "," . $units . "," . $score . "," . $user_id . "," . $current_level . "," . $current_semester?>">Edit</button></form></td>
                <td><form method="POST" action="delete_course.php"><button type="submit" name="delete" value="<?php echo $courseCode . "," . $user_id . "," . $current_level . "," . $current_semester?>" onclick="return confirm('Are you sure you want to delete <?php echo $courseCode ?>?')">Delete</button></form></td>
            </tr>
    <?php
    }
    if($current_level !== ""){ ?>
        </tbody></table>
        <h3>Semester GPA: <?php echo semester_gpa($user_id,$current_level,$current_semester) ?></h3>
    <?php
        }
    else{?>
            <p>No Courses Added</p>
        <?php 
        } 
    }
    ?>
    </body>
</html>