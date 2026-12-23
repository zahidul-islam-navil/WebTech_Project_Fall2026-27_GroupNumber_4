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

function validateStatus($Status)
{
    if($Status == "")
    {
        return "Select Task Status";
    }
    return "";
}

$EId = $User["e_id"];

$Success = "";
$Error = "";
$StatusError = "";

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $SubtaskId = $_POST["subtaskId"];
    $Status = $_POST["status"];
    $StatusError = validateStatus($Status);

    if($StatusError == "")
    {
        if($db->updateTaskStatus($EId, $SubtaskId, $Status))
        {
            $Success = "Task Status Updated Successfully";
        }
        else
        {
            $Error = "Task Status Update Failed";
        }
    }
}

$Tasks = $db->getEmployeeTasks($EId);

?>