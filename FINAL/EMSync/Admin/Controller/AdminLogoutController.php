<?php

session_start();

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" &&
   isset($_SESSION["admin_token"]) &&
   is_string($_POST["csrf_token"] ?? null) &&
   hash_equals($_SESSION["admin_token"], $_POST["csrf_token"]))
{
    unset($_SESSION["admin_logged_in"], $_SESSION["admin_id"],
          $_SESSION["admin_username"], $_SESSION["admin_token"],
          $_SESSION["admin_message"]);

    session_regenerate_id(true);
}

header("Location: ../View/Pages/AdminLogin.php");
exit();

?>
