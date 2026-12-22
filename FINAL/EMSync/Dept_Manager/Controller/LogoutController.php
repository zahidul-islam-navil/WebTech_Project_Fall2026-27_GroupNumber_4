<?php

session_start();
session_unset();
session_destroy();

setcookie("remember_user", "", time() - 86400, "/");

header("Location: ../View/page/Login.php");
exit();

?>