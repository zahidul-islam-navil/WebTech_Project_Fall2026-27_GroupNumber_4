<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true || !isset($_SESSION["employee_id"]))
{
    header("Location: emp_login.php");
    exit();
}

$db = new Database();

$Notices = $db->getNotices();

?>