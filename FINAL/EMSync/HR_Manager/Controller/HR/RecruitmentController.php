<?php
session_start();

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

require_once __DIR__ . "/../../Model/db.php";
function validateCandidate1($Candidate1)
{
    if($Candidate1 == "")
    {
        return "Candidate1 Is Required";
    }
    if($Candidate1 != "Interview" && $Candidate1 != "Shortlisted" && $Candidate1 != "Hired" && $Candidate1 != "Rejected")
    {
        return "Select a valid Candidate1";
    }
    return "";
}

function validateCandidate2($Candidate2)
{
    if($Candidate2 == "")
    {
        return "Candidate2 Is Required";
    }
    if($Candidate2 != "Interview" && $Candidate2 != "Shortlisted" && $Candidate2 != "Hired" && $Candidate2 != "Rejected")
    {
        return "Select a valid Candidate2";
    }
    return "";
}

function validateCandidate3($Candidate3)
{
    if($Candidate3 == "")
    {
        return "Candidate3 Is Required";
    }
    if($Candidate3 != "Interview" && $Candidate3 != "Shortlisted" && $Candidate3 != "Hired" && $Candidate3 != "Rejected")
    {
        return "Select a valid Candidate3";
    }
    return "";
}

$Candidate1 = "Shortlisted";
$Candidate2 = "Shortlisted";
$Candidate3 = "Interview";

$Candidate1Error = "";
$Candidate2Error = "";
$Candidate3Error = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Candidate1 = trim($_POST["candidate1"] ?? "");
    $Candidate2 = trim($_POST["candidate2"] ?? "");
    $Candidate3 = trim($_POST["candidate3"] ?? "");

    $Candidate1Error = validateCandidate1($Candidate1);
    $Candidate2Error = validateCandidate2($Candidate2);
    $Candidate3Error = validateCandidate3($Candidate3);

    if($Candidate1Error == "" &&
       $Candidate2Error == "" &&
       $Candidate3Error == "")
    {
        $Message = "Recruitment validation successful";
    }
}
?>
