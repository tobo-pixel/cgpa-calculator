<!DOCTYPE html>
<html>
    <head>
        <title>CGPA Calculation</title>
    </head>
    <body>
        <?php if (isset($_POST['courseNum'])){
            $name = htmlspecialchars($_POST['name']);
            $matricNo = htmlspecialchars($_POST['matricNo']);
            $courseNum = htmlspecialchars($_POST['courseNum']);
            ?>
            <form method="POST" action="calculate_gpa.php">
                <?php
            for($n=0;$n<$courseNum;$n++){
                ?>
                <div>
                        <label for="courseCode"><?php echo ($n+1) . ". "  ?>Course Code</label>
                        <input type="text" id="courseCode" name="courseCode[]" required>
                        <label for="units">Units</label>
                        <input type="number" id="units" name="units[]" required>
                        <label for="score">Score(over 100)</label>
                        <input type="number" id="score" name="score[]" min="0" max="100" required>
                        <br><br>
                </div>
                <?php
            }
            ?>
            <button type="submit" name="calculate">Calculate GPA</button>
            </form>
            <?php
        }
        ?>
    </body>
</html>