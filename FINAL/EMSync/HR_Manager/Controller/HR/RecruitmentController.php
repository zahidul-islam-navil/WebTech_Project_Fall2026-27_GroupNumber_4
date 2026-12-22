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

if(!isset($_SESSION["hiring_token"]))
{
    $_SESSION["hiring_token"] = bin2hex(random_bytes(32));
}

function validateDecision($Decision)
{
    if($Decision == "")
    {
        return "Decision Is Required";
    }

    if($Decision != "Approved" && $Decision != "Rejected")
    {
        return "Select a valid Decision";
    }

    return "";
}

$DecisionError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Token = $_POST["hiring_token"] ?? "";

    if(!is_string($Token) ||
       !hash_equals($_SESSION["hiring_token"], $Token))
    {
        http_response_code(403);
        exit("Invalid form request");
    }

    $RequestId = (int)($_POST["request_id"] ?? 0);
    $Decision = trim($_POST["decision"] ?? "");
    $Response = trim($_POST["response"] ?? "");

    $DecisionError = validateDecision($Decision);

    if($RequestId <= 0)
    {
        $Message = "Invalid hiring request";
    }
    else if($DecisionError == "")
    {
        if($db->updateHiringStatus($RequestId, $Decision,
                                   $Response, $HrId))
        {
            $Message = "Hiring request updated successfully";
        }
        else
        {
            $Message = "Unable to update hiring request";
        }
    }
}

$Requests = $db->getHiringRequests($HrId);
?>