<?php

session_start();

// Clear session data
session_unset();

// Destroy the session
session_destroy();

// Remove the Remember Me cookie
setcookie("remember_user", "", time() - 86400, "/");

// Return to the login page
header("Location: ../View/page/Login.php");
exit();

?>