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
            <div class="namerow">
            <div class="input-wrapper">
                <img src="icons/user-round.svg">
                <input type="text" name="lastname" placeholder="Lastname" class="inputtextbox" required></div>
            <div class="input-wrapper">
                <img src="icons/user-round.svg">    
                <input type="text" name="firstname" placeholder="Firstname" class="inputtextbox" required></div></div>
            <div class="namerow">
            <div class="input-wrapper">
                <img src="icons/user-round.svg">
                <input type="text" name="middlename" placeholder="Midlename" class="inputtextbox"></div>
            <div class="input-wrapper">
                <img src="icons/id-card.svg">
                <input type="text" name="username" placeholder="Username" class="inputtextbox" required></div></div>
            <div class="input-wrapper">
                <img src="icons/lock.svg">
                <input type="password" name="password" class="inputtextbox" placeholder="Password" required></div>
            <div class="input-wrapper">
                <img src="icons/lock.svg">
                <input type="password" name="confirmpassword" class="inputtextbox" placeholder="Confirm Password" required><br><br></div>
            <button type="submit" class="inputbutton">Sign Up</button>
        </form>
        <br><hr>
        <p>Already have an account?<a href="loginpage.php">Log in</a></p>
        </div>
    </body>
</html>