<?php
session_start();

require_once __DIR__ . "/../../Model/db.php";

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

$db = new Database();

$user = $db->getEmployee($_SESSION["employee_id"]);

if(!$user)
{
    header("Location: hr_logout.php");
    exit();
}
$TotalEmployees = $db->getTotalEmployees();
$PendingLeaves = $db->getPendingLeaves();
$TotalNotices = $db->getTotalNotices();
$PresentToday = $db->getPresentToday();
$AbsentToday = $db->getAbsentToday();
$ApprovedLeaves = $db->getApprovedLeaves();
?>