<!DOCTYPE html>
<html lang="en">
    <head>
        <title>LOGIN PAGE</title>
    </head>
    <body>
        <?php 
        $message = "";
        if(isset($_GET['message'])){
            $message = $_GET['message'];
        } ?>
        <h2>SIGN IN</h2>
        <form method="POST" action="authentication.php">
            <input type="text" name="username" placeholder="&#128100  USERNAME" required>
            <input type="password" name="password" placeholder="&#123274  PASSWORD" required>
            <button type="submit">Login</button>
        </form>
        <p><?php echo htmlspecialchars($message) ?></p>
        <a href="signuppage.php">Sign up</a>
    </body>
</html>
