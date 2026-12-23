<?php
session_start();

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

require_once __DIR__ . "/../../Model/db.php";
 $db = new Database();

$HrId = (int)$_SESSION["hr_id"];

 

function validateLeave($Leave)
{
    if($Leave == "")
    {
        return "Leave Decision Is Required";
    }

    if($Leave != "Approved" && $Leave != "Rejected")
    {
        return "Select a valid Leave Decision";
    }

    return "";
}

$LeaveError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
     
   

    $LeaveId = (int)($_POST["leave_id"] ?? 0);
    $Leave = trim($_POST["leave"] ?? "");

    $LeaveError = validateLeave($Leave);

    if($LeaveId <= 0)
    {
        $Message = "Invalid leave request";
    }
    else if($LeaveError == "")
    {
        if($db->updateLeaveStatus($LeaveId, $Leave, $HrId))
        {
            $Message = "Leave updated successfully";
        }
        else
        {
            $Message = "Unable to update leave request";
        }
    }
}

$Leaves = $db->getLeaveRequests();
?>
