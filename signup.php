




<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Sign In</title>
    <link rel="stylesheet" href="signup.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="images/kosovo.png" class="logo">
        </div>
        <div class="form-box">
            <h2>Sign up</h2>
            <p>Për me votu ne zgjedhjet parlamentare 2025.</p>
            <form action="signupLogic.php" method="post">
                <input class="inputs" type="text" placeholder="Name" name="name" required>
                <input class="inputs" type="text" placeholder="Surname" name="surname" required>
                <input class="inputs" type="email" placeholder="Email" name="email" required>
                <div class="password-box">
                    <input class="inputs" type="password" placeholder="Password" name="password" required>
                    <button type="button" class="show-btn">show</button>
                </div>
                <div class="password-box">
                    <input class="inputs" type="password" placeholder="Confirm password" name="confirm" required>
                    <button type="button" class="show-btn">show</button>
                </div>
                <button type="submit" class="sign-in-btn" name="submit">Sign up</button>
            </form>
            <p class="join-now">Have an account? <a href="login.php">Log in</a></p>
        </div>
        <footer>
            <a href="#">User Agreement</a>
            <a href="#">Privacy Policy</a>
            <a href="#">Community Guidelines</a>
            <a href="#">Cookie Policy</a>
            <a href="#">Copyright Policy</a>
            <a href="#">Send Feedback</a>
            <a href="#">Language</a>
        </footer>
    </div>
</body>
</html>