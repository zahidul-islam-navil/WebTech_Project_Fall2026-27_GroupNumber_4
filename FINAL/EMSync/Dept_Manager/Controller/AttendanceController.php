<?php

require_once __DIR__ . "/../Model/db.php";

session_start();


// Check whether the user is logged in
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true)
{
    header("Location: Login.php");
    exit();
}


// Get the logged-in manager's department
$dept = $_SESSION["dept"] ?? "";

if ($dept == "")
{
    exit("Department information is missing. Please log in again.");
}


// Create a token for the leave decision forms
if (empty($_SESSION["csrf_token"]))
{
    $_SESSION["csrf_token"] = bin2hex(random_bytes(32));
}

$Message = "";
$attendanceList = array();
$leaveList = array();

$db = new Database();


// Process an approve or reject request
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $token = $_POST["csrf_token"] ?? "";
    $leaveId = filter_var($_POST["leave_id"] ?? "", FILTER_VALIDATE_INT);
    $decision = $_POST["decision"] ?? "";

    if (!is_string($token) || !hash_equals($_SESSION["csrf_token"], $token))
    {
        $Message = "The request could not be verified. Please try again.";
    }
    else if (!$leaveId || $leaveId < 1)
    {
        $Message = "Invalid leave request.";
    }
    else if ($decision != "Approved" && $decision != "Rejected")
    {
        $Message = "Please select a valid decision.";
    }
    else
    {
        $updated = $db->updateLeaveStatus($leaveId, $decision, $dept);

        if ($updated)
        {
            $Message = "Leave request " . strtolower($decision) . " successfully.";
        }
        else
        {
            $Message = "The request could not be updated. It may have already been processed.";
        }
    }
}


// Load the department's attendance and leave requests
$attendanceList = $db->getAttendanceByDept($dept);
$leaveList = $db->getLeaveRequestsByDept($dept);

?>