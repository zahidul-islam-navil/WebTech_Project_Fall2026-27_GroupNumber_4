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

$Success = "";
$Error = "";

$TodayAttendance = $db->getTodayAttendance($EId);

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    if(isset($_POST["checkIn"]))
    {
        if($TodayAttendance)
        {
            $Error = "Attendance already recorded today";
        }
        else
        {
            if($db->checkIn($EId))
            {
                $Success = "Check In Successful";
            }
            else
            {
                $Error = "Check In Failed";
            }
        }
    }

    if(isset($_POST["checkOut"]))
    {
        if($db->checkOut($EId))
        {
            $Success = "Check Out Successful";
        }
        else
        {
            $Error = "Check Out Failed";
        }
    }
}

$TodayAttendance = $db->getTodayAttendance($EId);
$AttendanceHistory = $db->getAttendanceHistory($EId);

?>