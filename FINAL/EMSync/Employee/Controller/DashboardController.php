<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true || !isset($_SESSION["employee_id"]))
{
    header("Location: emp_login.php");
    exit();
}

$EmployeeId = $_SESSION["employee_id"];

$db = new Database();
$User = $db->getEmployee($EmployeeId);

if(!$User)
{
    header("Location: emp_login.php");
    exit();
}

$EId = $User["e_id"];

$TodayAttendance = $db->getTodayAttendance($EId);

$PendingLeaveCount = $db->getPendingLeaveCount($EId);

$Tasks = $db->getEmployeeTasks($EId);
$TaskCount = $Tasks->num_rows;

$Notices = $db->getNotices();
$LatestNotice = $Notices->fetch_assoc();

?>