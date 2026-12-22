<?php

require_once __DIR__ . "/../Model/db.php";

session_start();


// Check whether the user is logged in
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true)
{
    header("Location: Login.php");
    exit();
}


// Get notices from the database
$db = new Database();

$noticeList = $db->getNotices();

?>