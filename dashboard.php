<!DOCTYPE html>
<html>
    <head>
        <title>Homepage</title>
    </head>
    <body>
    <header>Logged in as <?php echo $_SESSION['fullname'] ?></header>
    <h1>Welcome back <?php echo $_SESSION['username'] ?></h1>
    <?php
    if(!isset($_SESSION['username']) || !isset($_SESSION['user_id']) || !isset($_SESSION['fullname'])){
        $message = "Please Login first";
        header("Location: loginpage.php?message=".urlencode($message));
        exit();
    }
    include 'navigation.php';
    require 'database_connection.php';
    $user_id = $_SESSION['user_id'];
    $sql = "SELECT course_code, units, score, level, semester FROM courses WHERE user_id=? 
    ORDER BY level, semester";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"i",$user_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $current_level = "";
    $current_semester = "";
    while($row = mysqli_fetch_assoc($result)){
        if($row['level'] != $current_level || $row['semester']!= $current_semester){
            if($current_level !== "" && $current_semester !== ""){?>
                </tbody></table>
                <br><br>
                <?php 
            }?>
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
                <td><?php echo htmlspecialchars($row['course_code']) ?></td>
                <td><?php echo htmlspecialchars($row['units']) ?></td>
                <td><?php echo htmlspecialchars($row['score']) ?></td>
                <td><?php  ?></td>
            </tr>
    <?php
    if($current_level !== ""){ ?>
            </tbody></table>
    <?php
        } 
    } ?>
    </body>
</html>

