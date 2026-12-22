<?php
include __DIR__ . "/../../../Controller/HR/LoginController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HR Login</title>

    <link rel="stylesheet" href="../../Design/hr_css/hr_portal.css">
    <link rel="stylesheet" href="../../Design/hr_css/hr_main.css">
    <link rel="stylesheet" href="../../Design/common.css">
    <script src="../../JS/hr_js/hr_portal.js" defer></script>
</head>

<body>

    <header class="pagehead">
        <div class="logo">
            <h3>EMSync</h3>
        </div>
    </header>

    <nav class="page_nav">
        <div class="nav_item">
            <a href="../../../index.php">Home</a>
            <a href="hr_login.php" class="active">Login</a>
            <a href="hr_registration.php">Registration</a>
        </div>
    </nav>

    <main class="login_main">
        <h2>HR Login</h2>

        <form method="post" action="" onsubmit="return validatelogin()" onreset="clearloginerror()" novalidate>

            <div class="field">
                <label for="loginid">HR Manager ID</label>

                <input type="text" id="loginid" name="loginid"
                       placeholder="Enter HR Manager ID"
                       value="<?php echo htmlspecialchars($EmployeeID); ?>">

                <span id="loginiderr" class="err_msg">
                    <?php echo $EmployeeIDError; ?>
                </span>
            </div>

            <div class="field">
                <label for="loginpassword">Password</label>

                <input type="password" id="loginpassword"
                       name="loginpassword" placeholder="Enter Password">

                <p id="passerr" class="err_msg">
                    <?php echo $PasswordError; ?>
                </p>
            </div>

            <div class="checkbox_field">
                <input type="checkbox" id="rememberMe" name="rememberMe"
                       <?php if($Remember) echo "checked"; ?>>

                <label for="rememberMe">Remember me</label>
            </div>

            <div class="form_btn">
                <button type="submit">Login</button>
                <button type="reset" class="reset-button">Reset</button>
            </div>

        </form>

        <p class="err_msg">
            <?php echo htmlspecialchars($LoginMessage); ?>
        </p>

        <p class="bottom-link">
            Don't have an account?
            <a href="hr_registration.php">Register</a>
        </p>

    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>