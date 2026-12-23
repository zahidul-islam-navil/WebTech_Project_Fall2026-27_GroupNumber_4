<?php

session_start();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    unset($_SESSION["admin_logged_in"], $_SESSION["admin_id"],
          $_SESSION["admin_username"],
          $_SESSION["admin_message"]);

    session_regenerate_id(true);
}

header("Location: ../View/Pages/AdminLogin.php");
exit();

?>
