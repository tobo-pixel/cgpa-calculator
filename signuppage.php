<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Signup</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body class="inputbody">
        <?php $errmessage = "";
        if (isset($_GET['errmessage'])){
            $errmessage = $_GET['errmessage'];
        } ?>
        <div class="inputdetails">
            <h2>Create account</h2>
            <hr>
            <br>
            <?php if($errmessage !== ""){ ?>
            <p class="errormessage"><?php echo $errmessage ?></p>
            <?php } ?>
        <form class="forminputs" method="POST" action="signup.php">
            <div class="namerow"><input type="text" name="lastname" placeholder="Lastname" class="inputtextbox" required>
            <input type="text" name="firstname" placeholder="Firstname" class="inputtextbox" required></div>
            <div class="namerow"><input type="text" name="middlename" placeholder="Midlename" class="inputtextbox">
            <input type="text" name="username" placeholder="Username" class="inputtextbox" required></div>
            <input type="password" name="password" class="inputtextbox" placeholder="Password" required>
            <input type="password" name="confirmpassword" class="inputtextbox" placeholder="Confirm Password" required><br><br>
            <button type="submit" class="inputbutton">Sign Up</button>
        </form>
        <br><hr>
        <p>Already have an account?<a href="loginpage.php">Log in</a></p>
        </div>
    </body>
</html>