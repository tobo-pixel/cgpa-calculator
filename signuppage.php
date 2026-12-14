<!DOCTYPE html>
<html>
    <head>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="A student focused CGPA calculator based on Nigerian 4.0 system that helps to manage courses, calculate semester and level GPAs, track your cumulative academic performance and simulate future result to see how different scores affect your CGPA">
        <title>Create Account - CGPA Calculator</title>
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
            <div class="input-wrapper">
                <img src="icons/user-round.svg">
                <input type="text" name="fullname" placeholder="Fullname" class="inputtextbox" required></div>
            <div class="input-wrapper">
                <img src="icons/id-card.svg">
                <input type="text" name="username" placeholder="Username" class="inputtextbox" required></div>
            <div class="input-wrapper">
                <img src="icons/lock.svg">
                <div class="passwordwrappersignup">
                <input id="password" type="password" name="password" class="inputtextbox" placeholder="Password" required>
                <button type="button" class="eye"><img src="icons/eye-off.svg" alt="show password"></button></div></div>
            <div class="input-wrapper">
                <img src="icons/lock.svg">
                <div class="passwordwrappersignup">
                <input id="password" type="password" name="confirmpassword" class="inputtextbox" placeholder="Confirm Password" required>
                <button type="button" class="eye"><img src="icons/eye-off.svg" alt="show password"></button></div></div>
            <button type="submit" class="inputbutton">Sign Up</button>
        </form>
        <br><hr>
        <p>Already have an account?<a href="loginpage.php">Log in</a></p>
        </div>
        <script src="showpassword.js" defer></script>
    </body>
</html>