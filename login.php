<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <form action="connection.php" method="post">
        <legend>Login form</legend><hr><br><br>
        <input type="text" name="username" placeholder="Enter your username" required><br><br>
        <input type="password" name="password" placeholder="Enter your password " required><br><br>
        <button type="submit" name="login">Login</button><br><br>
        <div>
        Don't You Have An Account?&larr;<a href="register.php">Register</a>
    </div><br><br>
    <div>&rarr;<a href="forgot.html">Forget Your Password</a></div>
    </form>
</body>
</html>