<!DOCTYPE html>
<html lang="en">
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Log in to your account to access your academic dashboard, track your GPA and manage your courses">
        <title>Login - CGPA Calculator</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="inputbody">
        <?php 
        $message = "";
        if(isset($_GET['message'])){
            $message = $_GET['message'];
        } 
        $success = "";
        if(isset($_GET['success'])){
            $success = $_GET['success'];
        }
        ?>
        <div class="logindetails">
        <h2>Sign in</h2>
        <hr>
        <br>
        <?php
        if($message !== ""){?>
        <p class="errormessage"><?php echo htmlspecialchars($message) ?></p>
        <?php }
        if($success !== ""){?>
        <p class="successmessage"><?php echo htmlspecialchars($success) ?></p>
        <?php } ?>
        <form class="forminputs" method="POST" action="authentication.php">
            <div class="input-wrapper">
            <img src="icons/user-round.svg">
            <input type="text" name="username" placeholder="Username" class="logintextbox" required></div>
            <div class="input-wrapper">
            <img src="icons/lock.svg">
            <div class="passwordwrapper"><input id="password" type="password" name="password" placeholder="Password" class="logintextbox" required>
            <button type="button" class="eye"><img src="icons/eye-off.svg" alt="show password"></button></div></div>
            <button class="inputbutton" type="submit">Login</button>
        </form>
        <br>
        <hr>
        <p>Don't have an account?<a class="purpletext" href="signuppage.php">Sign up</a></p>
        </div>
        <script src="showpassword.js" defer></script>
    </body>
</html>
