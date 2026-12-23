<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if (empty($_SESSION["logged_in"]) || empty($_SESSION["user_id"]))
{
    header("Location: Login.php");
    exit();
}

$managerId = (int) $_SESSION["user_id"];
$db = new Database();
$manager = $db->getDashboardManager($managerId);

if (!$manager)
{
    session_destroy();
    header("Location: Login.php");
    exit();
}

if (empty($_SESSION["task_token"])) {
    $_SESSION["task_token"] = bin2hex(random_bytes(32));
}

$dept = $manager["dept"];
$memberList = $db->getDepartmentMembers($dept);

$statusList = array("Pending", "Accepted", "In Progress", "Completed");

// Validation functions
function validateAdminTask($adminTask)
{
    if ($adminTask == "") 
        {return "Please select a task";}
    return "";
}

function validateMember($assignMember)
{
    if ($assignMember == "") 
       { return "Please select a team member";}
    return "";
}

function validateTitle($subtaskTitle)
{
    if ($subtaskTitle == "") 
        {return "Please enter a sub-task title";}
    return "";
}

function validateDeadline($taskDeadline)
{
    if ($taskDeadline == "") 
        {return "Please select a deadline";}
    if ($taskDeadline < date("Y-m-d")) 
        {return "Deadline cannot be in the past";}
    return "";
}

function validateBreakdown($taskBreakdown)
{
    if ($taskBreakdown == "") 
        {return "Please enter a task description";}
    return "";
}

function validateStatus($status, $statusList)
{
    if ($status == "") 
        {return "Please select a status";}
    if (!in_array($status, $statusList)) 
        {return "Please select a valid status";}
    return "";
}

$adminTask = $assignMember = $subtaskTitle = $taskDeadline = $taskBreakdown = "";
$AdminTaskError = $AssignMemberError = $TitleError = $DeadlineError = $BreakdownError = "";
$Message = $StatusMessage = "";

$isTaskPost = ($_SERVER["REQUEST_METHOD"] ?? "") === "POST";
$submittedToken = $_POST["csrf_token"] ?? "";
$assignTask = $isTaskPost && isset($_POST["assignTask"]);
$updateStatus = $isTaskPost && isset($_POST["updateStatus"]);

if (($assignTask || $updateStatus) &&
    (!is_string($submittedToken) || !hash_equals($taskToken, $submittedToken)))
{
    $verificationMessage = "The form could not be verified. Please try again.";
    if ($assignTask)
    {
        $Message = $verificationMessage;
    }
    else
    {
        $StatusMessage = $verificationMessage;
    }
}
// Assign sub-task form
else if ($assignTask)
{
    $adminTask = trim($_POST["adminTask"] ?? "");
    $assignMember = trim($_POST["assignMember"] ?? "");
    $subtaskTitle = trim($_POST["subtaskTitle"] ?? "");
    $taskDeadline = trim($_POST["taskDeadline"] ?? "");
    $taskBreakdown = trim($_POST["taskBreakdown"] ?? "");

    $AdminTaskError = validateAdminTask($adminTask);
    $AssignMemberError = validateMember($assignMember);
    $TitleError = validateTitle($subtaskTitle);
    $DeadlineError = validateDeadline($taskDeadline);
    $BreakdownError = validateBreakdown($taskBreakdown);

    if ($AdminTaskError == "" && $AssignMemberError == "" && $TitleError == "" && $DeadlineError == "" && $BreakdownError == "")
    {
        if ($db->assignEmployeeTask((int)$adminTask, (int)$assignMember, $subtaskTitle, $taskBreakdown, $taskDeadline, $managerId))
        {
            $Message = "Sub-task assigned successfully.";
            $adminTask = $assignMember = $subtaskTitle = $taskDeadline = $taskBreakdown = "";
        }
        else
        {
            $Message = "The sub-task could not be assigned. Please try again.";
        }
    }
    else
    {
        $Message = "Please fix the errors shown above.";
    }
}

// Update task status form
else if ($updateStatus)
{
    $taskId = trim($_POST["task_id"] ?? "");
    $status = trim($_POST["status"] ?? "");

    if (validateAdminTask($taskId) != "" || !in_array($status, $statusList))
    {
        $StatusMessage = "Please select a valid task and status.";
    }
    else if ($db->updateManagerTaskStatus((int)$taskId, $status, $managerId))
    {
        $StatusMessage = "Status of task " . $taskId . " updated to " . $status . ".";
    }
    else
    {
        $StatusMessage = "The status could not be updated. Please try again.";
    }
}

// Fetch updated lists AFTER POST operations so the taskboard shows live changes
$taskList = $db->getManagerTasks($managerId);
$progressList = $db->getTaskProgress($managerId);
?>