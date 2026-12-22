<?php
session_start();

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

require_once __DIR__ . "/../../Model/db.php";
function validateLeave1($Leave1)
{
    if($Leave1 == "")
    {
        return "Leave1 Is Required";
    }
    if($Leave1 != "Pending" && $Leave1 != "Approved" && $Leave1 != "Rejected")
    {
        return "Select a valid Leave1";
    }
    return "";
}

function validateLeave2($Leave2)
{
    if($Leave2 == "")
    {
        return "Leave2 Is Required";
    }
    if($Leave2 != "Pending" && $Leave2 != "Approved" && $Leave2 != "Rejected")
    {
        return "Select a valid Leave2";
    }
    return "";
}

function validateLeave3($Leave3)
{
    if($Leave3 == "")
    {
        return "Leave3 Is Required";
    }
    if($Leave3 != "Pending" && $Leave3 != "Approved" && $Leave3 != "Rejected")
    {
        return "Select a valid Leave3";
    }
    return "";
}

$Leave1 = "Pending";
$Leave2 = "Pending";
$Leave3 = "Pending";

$Leave1Error = "";
$Leave2Error = "";
$Leave3Error = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Leave1 = trim($_POST["leave1"] ?? "");
    $Leave2 = trim($_POST["leave2"] ?? "");
    $Leave3 = trim($_POST["leave3"] ?? "");

    $Leave1Error = validateLeave1($Leave1);
    $Leave2Error = validateLeave2($Leave2);
    $Leave3Error = validateLeave3($Leave3);

    if($Leave1Error == "" &&
       $Leave2Error == "" &&
       $Leave3Error == "")
    {
        $Message = "Leave validation successful";
    }
}
?>
