<?php
include "../../Controller/AdminLoginController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Admin Login</title>
    <link rel="stylesheet" href="../Design/admin.css">
</head>

<body class="auth-body">

    <div class="auth-container">
        <div class="auth-header">
            <img src="../Images/ems-logo.jpg">
            <h1>Welcome Back!</h1><br>
        </div>

        <form id="adminLoginForm" method="post" action="">
            <fieldset>
                <legend>Login Credentials</legend>

                <table class="form-table">
                    <tr>
                        <td><label for="username">Username: </label></td>
                        <td>
                            <input type="text" id="username" name="UserName"
                            placeholder="Enter username (admin)"
                            value="<?php echo htmlspecialchars($UserName); ?>">

                            <span class="LoginError">
                                <?php echo $UserNameError; ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="password">Password: </label></td>
                        <td>
                            <input type="password" id="password" name="Password"
                            placeholder="Enter password (admin)"
                            value="<?php echo htmlspecialchars($Password); ?>">

                            <span class="LoginError">
                                <?php echo $PasswordError; ?>
                            </span>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <p>
                <input type="checkbox" name="remember" id="remember"
                <?php if($Remember) echo "checked"; ?>> Remember Me
            </p>

            <div class="form-buttons">
                <input type="submit" id="submit" value="Login">
                <input type="reset" id="reset" value="Reset">
            </div>

        </form>

        <p><?php echo $Message; ?></p>

        <div class="auth-footer">
            Need an administrator account?
            <a href="AdminRegistration.php">Register here</a>
            <br><br>
            <a href="../../../index.php">&larr; Back to Home</a>
        </div>

    </div>

</body>
</html>