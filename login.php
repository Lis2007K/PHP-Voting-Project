






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>LinkedIn Sign In</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-1BmE4kWBq78iYhFldvKuhfTAU6auU8tT94WrHftjDbrCEXSU1oBoqyl2QvZ6jIW3" crossorigin="anonymous">
    <link rel="stylesheet" href="login.css">
</head>
<body>
    <div class="container">
        <div class="logo">
            <img src="images/kosovo.png" class="logo">
        </div>
        <div class="form-box">
            <h2>Sign up</h2>
            <p>Për me votu ne zgjedhjet parlamentare 2025.</p>
            <form action="loginLogic.php" method="post">
                    <input type="email" class="inputs" placeholder="Email" name="email" required>
                <div class="password-box">
                    <input type="password" class="inputs" placeholder="Password" required name="password">
                    <button type="button" class="show-btn">show</button>
                </div>
                <a href="#" class="forgot-link">Forgot password?</a>
                <button type="submit" class="sign-in-btn" name="submit">Log in</button>
            </form>
            <p class="join-now">New to our page? <a href="signup.php">Join now</a></p>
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