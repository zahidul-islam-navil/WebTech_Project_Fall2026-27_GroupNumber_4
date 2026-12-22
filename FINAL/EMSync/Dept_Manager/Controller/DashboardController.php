<?php

require_once __DIR__ . "/../Model/db.php";

session_start();


// Check whether the manager is logged in
if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] != true ||
    empty($_SESSION["user_id"])
)
{
    header("Location: Login.php");
    exit();
}


$managerId = (int) $_SESSION["user_id"];

$db = new Database();


// Get manager information
$manager = $db->getDashboardManager($managerId);

if (!$manager)
{
    $_SESSION = array();
    session_destroy();

    header("Location: Login.php");
    exit();
}


$name = $manager["name"];
$username = $manager["username"];
$dept = $manager["dept"];


// Keep session information updated
$_SESSION["name"] = $name;
$_SESSION["username"] = $username;
$_SESSION["dept"] = $dept;


// Get dashboard data
$totalEmployees = $db->countDepartmentEmployees($dept);
$presentCount = $db->countPresentEmployees($dept);
$ongoingTasks = $db->countManagerTasks($managerId);
$pendingLeaves = $db->countPendingLeaves($dept);
$totalNotices = $db->countNotices();

$noticeList = $db->getDashboardNotices();

?>