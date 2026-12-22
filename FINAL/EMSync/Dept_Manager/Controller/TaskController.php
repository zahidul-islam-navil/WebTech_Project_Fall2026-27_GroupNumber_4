<?php
require_once __DIR__ . "/../Model/db.php";
session_start();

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
    $_SESSION = array();
    session_destroy();
    header("Location: Login.php");
    exit();
}

$dept = $manager["dept"];
if (empty($_SESSION["task_token"]))
{
    $_SESSION["task_token"] = bin2hex(random_bytes(32));
}

$taskList = $db->getManagerTasks($managerId);
$memberList = $db->getDepartmentMembers($dept);
$adminTask = $assignMember = $subtaskTitle = $taskDeadline = $taskBreakdown = "";
$AdminTaskError = $AssignMemberError = $TitleError = $DeadlineError = $BreakdownError = $Message = "";

function validateAdminTask($adminTask, $taskList)
{
    if ($adminTask == "") return "Please select a task";
    foreach ($taskList as $task)
    {
        if ((string)$task["id"] === $adminTask) return "";
    }
    return "Please select a valid task";
}

function validateMember($assignMember, $memberList)
{
    if ($assignMember == "") return "Please select a team member";
    foreach ($memberList as $member)
    {
        if ((string)$member["id"] === $assignMember) return "";
    }
    return "Please select a valid team member";
}

function validateTitle($subtaskTitle)
{
    if ($subtaskTitle == "") return "Please enter a sub-task title";
    if (strlen($subtaskTitle) > 150) return "Title must not exceed 150 characters";
    return "";
}

function validateDeadline($taskDeadline)
{
    if ($taskDeadline == "") return "Please select a deadline";
    $date = DateTime::createFromFormat("!Y-m-d", $taskDeadline);
    if (!$date || $date->format("Y-m-d") != $taskDeadline) return "Please enter a valid date";
    return "";
}

function validateBreakdown($taskBreakdown)
{
    if ($taskBreakdown == "") return "Please enter a task description";
    if (strlen($taskBreakdown) < 5) return "Task description must be at least 5 characters";
    return "";
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["assignTask"]))
{
    $adminTask = trim($_POST["adminTask"] ?? "");
    $assignMember = trim($_POST["assignMember"] ?? "");
    $subtaskTitle = trim($_POST["subtaskTitle"] ?? "");
    $taskDeadline = trim($_POST["taskDeadline"] ?? "");
    $taskBreakdown = trim($_POST["taskBreakdown"] ?? "");
    $token = $_POST["csrf_token"] ?? "";

    $AdminTaskError = validateAdminTask($adminTask, $taskList);
    $AssignMemberError = validateMember($assignMember, $memberList);
    $TitleError = validateTitle($subtaskTitle);
    $DeadlineError = validateDeadline($taskDeadline);
    $BreakdownError = validateBreakdown($taskBreakdown);

    if (!is_string($token) || !hash_equals($_SESSION["task_token"], $token))
    {
        $Message = "The request could not be verified. Please try again.";
    }
    else if ($AdminTaskError == "" && $AssignMemberError == "" && $TitleError == "" && $DeadlineError == "" && $BreakdownError == "")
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
$progressList = $db->getTaskProgress($managerId);
?>
