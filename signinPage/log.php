<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Escape Room - Log In</title>
    <link rel="stylesheet" type="text/css" href="log.css">
    <link rel="stylesheet" href="effects.css">
</head>

<body>
    <div class="wrapper">
        <!-- Sign-In Form -->
        <div class="form-wrapper sign-in">
            <form action="../BackEnd/register.php" method="post">
                <h2>Enter the Nightmare</h2>
                <div class="input-group">
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <div class="remember">
                    <label><input type="checkbox"> Remember me</label>
                </div>
                <button type="submit" name='signIn'>Login</button>
                <div class="signUp-link">
                    <p>Don't have an account? <a href="#" class="signUpBtn-link">Join the Game</a></p>
                </div>

                <!-- PHP Message for login -->
                <?php
                if (isset($_GET['error']) && $_GET['error'] == "invalid_credentials") {
                    echo "<div class='error-message'>Invalid Username or Password.</div>";
                }
                if (isset($_GET['success']) && $_GET['success'] == "registered") {
                    echo "<div class='success-message'>Successfully registered! You can now log in.</div>";
                }
                ?>
            </form>
        </div>

        <!-- Sign-Up Form -->
        <div class="form-wrapper sign-up">
            <form action="../BackEnd/register.php" method="post">
                <h2>Sign Up for the Hunt</h2>
                <div class="input-group">
                    <input type="text" name="username" required>
                    <label>Username</label>
                </div>
                <div class="input-group">
                    <input type="email" name="email" id="email" required placeholder=" " />
                    <label for="email">Email</label>
                </div>
                <div class="input-group">
                    <input type="password" name="password" required>
                    <label>Password</label>
                </div>
                <div class="remember1">
                    <label><input type="checkbox" name='terms' required>Accept <a href="../TermsAndConditons/terms.html">Terms and Conditions</a></label>
                </div>
                <button type="submit" name='signUp'>Sign Up</button>
                <div class="signUp-link">
                    <p>Already inside? <a href="#" class="signInBtn-link">Return to the Nightmare</a></p>
                </div>

                <!-- PHP Message for signup -->
                <?php
                if (isset($_GET['error']) && $_GET['error'] == "email_exists") {
                    echo "<div class='error-message'>This email is already registered.</div>";
                }
                ?>
            </form>
        </div>
    </div>

    <script src="log.js"></script>
    <script src="effects.js"></script>
</body>

</html>
