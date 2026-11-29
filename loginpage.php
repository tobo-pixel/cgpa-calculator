<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Login page</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="inputbody">
        <?php 
        $message = "";
        if(isset($_GET['message'])){
            $message = $_GET['message'];
        } ?>
        <div class="logindetails">
        <h2>Sign in</h2>
        <hr>
        <br>
        <?php
        if($message !== ""){?>
        <p class="errormessage"><?php echo htmlspecialchars($message) ?></p>
        <?php } ?>
        <form class="forminputs" method="POST" action="authentication.php">
            <input type="text" name="username" placeholder="&#128100  Username" class="logintextbox" required>
            <input type="password" name="password" placeholder="&#123274  Password" class="logintextbox" required>
            <button class="inputbutton" type="submit">Login</button>
        </form>
        <br>
        <hr>
        <p class="purpletext">Don't have an account?<a href="signuppage.php">Sign up</a></p>
        </div>
    </body>
</html>
