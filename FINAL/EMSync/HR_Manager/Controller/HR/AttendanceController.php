<?php
session_start();

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

require_once __DIR__ . "/../../Model/db.php";
function validateAttendance1($Attendance1)
{
    if($Attendance1 == "")
    {
        return "Attendance1 Is Required";
    }
    if($Attendance1 != "present" && $Attendance1 != "absent" && $Attendance1 != "late")
    {
        return "Select a valid Attendance1";
    }
    return "";
}

function validateAttendance2($Attendance2)
{
    if($Attendance2 == "")
    {
        return "Attendance2 Is Required";
    }
    if($Attendance2 != "present" && $Attendance2 != "absent" && $Attendance2 != "late")
    {
        return "Select a valid Attendance2";
    }
    return "";
}

function validateAttendance3($Attendance3)
{
    if($Attendance3 == "")
    {
        return "Attendance3 Is Required";
    }
    if($Attendance3 != "present" && $Attendance3 != "absent" && $Attendance3 != "late")
    {
        return "Select a valid Attendance3";
    }
    return "";
}

$Attendance1 = "present";
$Attendance2 = "present";
$Attendance3 = "present";

$Attendance1Error = "";
$Attendance2Error = "";
$Attendance3Error = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Attendance1 = trim($_POST["attendance1"] ?? "");
    $Attendance2 = trim($_POST["attendance2"] ?? "");
    $Attendance3 = trim($_POST["attendance3"] ?? "");

    $Attendance1Error = validateAttendance1($Attendance1);
    $Attendance2Error = validateAttendance2($Attendance2);
    $Attendance3Error = validateAttendance3($Attendance3);

    if($Attendance1Error == "" &&
       $Attendance2Error == "" &&
       $Attendance3Error == "")
    {
        $Message = "Attendance validation successful";
    }
}
?>
