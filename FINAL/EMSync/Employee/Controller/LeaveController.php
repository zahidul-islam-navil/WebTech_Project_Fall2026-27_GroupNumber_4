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

function validateLeaveType($LeaveType)
{
    if($LeaveType == "")
    {
        return "Select Leave Type";
    }
    return "";
}

function validateDate($EndDate, $StartDate)
{
    if($StartDate == "")
    {
        return "Select Start Date";
    }
    if($EndDate == "")
    {
        return "Select End Date";
    }
    if($EndDate < $StartDate)
    {
        return "End Date Cannot Be Before Start Date";
    }
    
    return "";
}

$LeaveType = "";
$StartDate = "";
$EndDate = "";
$Reason = "";
$LeaveError = "";
$DateError = "";

$Success = "";
$Error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $LeaveType = $_POST["leaveType"];
    $StartDate = $_POST["startDate"];
    $EndDate = $_POST["endDate"];
    $Reason = trim($_POST["reason"]);
    $LeaveError = validateLeaveType($LeaveType);
    $DateError = validateDate($EndDate, $StartDate);

    if($LeaveError == "" && $DateError == "")
    {
        if($db->applyLeave($EId, $LeaveType, $StartDate, $EndDate, $Reason))
        {
            $Success = "Leave Request Submitted Successfully";

            $LeaveType = "";
            $StartDate = "";
            $EndDate = "";
            $Reason = "";
        }
        else
        {
            $Error = "Leave Request Failed";
        }
    }
}

$LeaveHistory = $db->getLeaveHistory($EId);

?>