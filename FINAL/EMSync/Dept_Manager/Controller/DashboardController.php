<?php

require_once __DIR__ . "/../Model/db.php";

session_start();

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true || !isset($_SESSION["user_id"]))
{
    header("Location: Login.php");
    exit();
}

$managerId = (int) $_SESSION["user_id"];

$db = new Database();

// Get manager information
$manager = $db->getDashboardManager($managerId);

if(!$manager)
{
    session_destroy();
    header("Location: Login.php");
    exit();
}

$name = $_SESSION["name"] = $manager["name"];
$username = $_SESSION["username"] = $manager["username"];
$dept = $_SESSION["dept"] = $manager["dept"];

$noticeList = $db->getDashboardNotices();

?>