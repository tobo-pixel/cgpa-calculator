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
            <label for="lastname">Lastname: </label>
            <input type="text" name="lastname" placeholder="e.g John" required>
            <label for="firstname">First name: </label>
            <input type="text" name="firstname" placeholder="e.g David" required>
            <label for="middlename">Middle name: </label>
            <input type="text" name="middlename" placeholder="e.g Michael">
            <label for="username">Username: </label>
            <input type="text" name="username" placeholder="e.g John123(This is what you use to login)" required>
            <label for="password">Password: </label>
            <input type="password" name="password" required>
            <button type="submit">Sign Up</button>
            <p><?php echo $errmessage ?></p>
        </form>
    </body>
</html>