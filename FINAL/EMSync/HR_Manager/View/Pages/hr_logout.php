<?php

session_start();

session_unset();
session_destroy();

header("Location: hr_login.php");
exit();

?>