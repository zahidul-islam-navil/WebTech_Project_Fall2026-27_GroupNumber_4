<?php
session_start();

include __DIR__ . "/../Model/db.php";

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

$LeaveType = "";
$StartDate = "";
$EndDate = "";
$Reason = "";

$Success = "";
$Error = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $LeaveType = $_POST["leaveType"];
    $StartDate = $_POST["startDate"];
    $EndDate = $_POST["endDate"];
    $Reason = trim($_POST["reason"]);

    if($LeaveType == "" || $StartDate == "" || $EndDate == "" || $Reason == "")
    {
        $Error = "All Fields Are Required";
    }
    else if($LeaveType != "Casual Leave" && $LeaveType != "Medical Leave" && $LeaveType != "Vacation Leave")
    {
        $Error = "Invalid Leave Type";
    }
    else if($EndDate < $StartDate)
    {
        $Error = "End Date Cannot Be Before Start Date";
    }
    else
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