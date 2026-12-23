<?php
include "../../Controller/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Department Manager Login</title>
        <link rel="stylesheet" href="../Design/Login.css">
        <script src="../../Controller/Login.js" defer></script>
    </head>

    <body>
        <div class="container">
            <div class="header">
                <img src="../img/ems-logo.jpg" alt="logo" id="logo">
                <h1>EMSync (Employee Management System)</h1>
            </div>

            <div class="topnav">
                <a href="../../../index.php">Home</a>
                <a href="Login.php" class="active">Portal</a>
            </div>

            <div class="login">
                <h2>Department Manager Login</h2>

                <form method="post" action="" onsubmit="return collect_data()">
                    <fieldset>
                        <div class="field">
                            <label for="username">Username</label>
                            <input type="text" id="username" name="username" placeholder="Enter Username" value="<?php echo htmlspecialchars($UserName); ?>">
                            <p id="usernameError" class="error"><?php echo $UserNameError; ?></p>
                        </div>

                        <div class="field">
                            <label for="loginPassword">Password</label>
                            <input type="password" id="loginPassword" name="password" placeholder="Enter password" value="<?php echo htmlspecialchars($Password); ?>">
                            <p id="loginPasswordError" class="error"><?php echo $PasswordError; ?></p>
                        </div>

                        <div class="field remember-field">
                            <input type="checkbox" name="remember" id="remember" <?php if ($Remember) echo "checked"; ?>>
                            <label for="remember">Remember Me</label>
                        </div>

                        <input type="submit" value="Login" id="login">
                        <input type="reset" value="Reset" id="reset">
                    </fieldset>

                    <p id="Message"><?php echo $Message; ?></p>

                    <p class="bottom-link">Don't have an account? 
                        <a href="Registration.php">Register</a>
                    </p>
                </form>
            </div>
        </div>

        <div class="footer">
            <h5>Created By MD Afsan Abid</h5>
        </div>
    </body>
</html>