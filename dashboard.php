<?php session_start() ?>
<!DOCTYPE html>
<html>
    <head>
        <title>Homepage</title>
    </head>
    <body>
    <header>Logged in as <?php echo $_SESSION['fullname'] ?></header>
    <h1>Welcome <?php echo $_SESSION['username'] ?></h1>
    <?php
    if(!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || !isset($_SESSION['fullname'])){
        $message = "Please Login first";
        header("Location: loginpage.php?message=".urlencode($message));
        exit();
    }
    require 'navigation.php';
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
    <form method="GET">
    <label for="level">Level</label>
    <select name="level" id="level" onchange="this.form.submit()">
    <option value="">--Choose Level--</option>
    <?php foreach($levels as $level){ ?>
        <option value="<?php echo $level?>"><?php echo $level?></option>
    <?php
    }?>
    </select>
    </form>
    <form method="GET" action="">
    <label for="semester">Semester</label>
    <select name="semester" id="semester" onchange="this.form.submit()">
    <option value="">--Choose Semester--</option>
    <option value="First">First</option>
    <option value="Second">Second</option>
    </select>
    </form>
    <?php
    if(mysqli_num_rows($result) == 0){
        echo "No Courses added yet";
    }
    else{
        require 'grade.php';
    while($row = mysqli_fetch_assoc($result)){
        if($row['level'] != $current_level || $row['semester']!= $current_semester){
            if($current_level !== "" && $current_semester !== ""){?>
                </tbody></table>
                <br><br>
                <?php 
            }?>
            <br><br>
            <table>
            <caption><?php echo ($row['level'])." Level ".($row['semester'])." Semester" ?></caption>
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
                <br><br>
                <td><?php echo htmlspecialchars($row['course_code']) ?></td>
                <td><?php echo htmlspecialchars($row['units']) ?></td>
                <td><?php echo htmlspecialchars($row['score']) ?></td>
                <td><?php echo grade(htmlspecialchars($row['score'])) ?></td>
            </tr>
    <?php
    if($current_level !== ""){ ?>
            </tbody></table>
    <?php
        }
    else{?>
            <p>No Courses Added</p>
        <?php 
        }
    } 
    }?>
    </body>
</html>