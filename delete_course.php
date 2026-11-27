<?php
require 'database_connection.php';
if(isset($_POST['delete'])){
    $parts = explode(",",$_POST['delete']);
    $code = $parts[0];
    $user_id = $parts[1];
    $level = $parts[2];
    $semester = $parts[3];
    $sql = "DELETE FROM courses WHERE user_id=? AND course_code=? AND level=? AND semester=?";
    $stmt = mysqli_prepare($conn,$sql);
    mysqli_stmt_bind_param($stmt,"isss",$user_id,$code,$level,$semester);
    mysqli_stmt_execute($stmt);
    if(mysqli_stmt_execute($stmt)){?>
    <script>
        alert("Course Successfully Deleted");
        window.location.href = 'dashboard.php';
    </script>
    <?php
    exit();
    }
    else{ 
        error_log("Course deletion error: " . mysqli_stmt_error($stmt))?>
        <script>
        alert(<?php "This Course could not be deleted" ?>);
        window.location.href = 'dashboard.php';
        </script>
        <?php
        exit();
        }
}