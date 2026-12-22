<?php
session_start();

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

require_once __DIR__ . "/../../Model/db.php";
function validateTitle($Title)
{
    if($Title == "")
    {
        return "Title Is Required";
    }
    return "";
}

function validateDescription($Description)
{
    if($Description == "")
    {
        return "Description Is Required";
    }
    return "";
}

$Title = "";
$Description = "";

$TitleError = "";
$DescriptionError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Title = trim($_POST["noticeTitle"] ?? "");
    $Description = trim($_POST["noticeDescription"] ?? "");

    $TitleError = validateTitle($Title);
    $DescriptionError = validateDescription($Description);

    if($TitleError == "" &&
       $DescriptionError == "")
    {
        $Message = "Notice validation successful";
    }
}
?>
