<!DOCTYPE html>
<html>
    <head>
        <title>Signup</title>
    </head>
    <body>
        <?php $errmessage = "";
        if (isset($_GET['errmessage'])){
            $errmessage = $_GET['errmessage'];
        } ?>
        <form method="POST" action="signup.php">
            <label for="fullname">Fullname: </label>
            <input type="text" name="fullname" placeholder="e.g John Michael">
            <label for="username">Username: </label>
            <input type="text" name="username" placeholder="e.g John">
            <label for="password">Password: </label>
            <input type="password" name="password">
            <p><?php echo $errmessage ?></p>
        </form>
    </body>
</html>