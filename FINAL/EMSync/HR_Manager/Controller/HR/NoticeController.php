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
if(!isset($_SESSION["notice_token"]))
{
    $_SESSION["notice_token"] = bin2hex(random_bytes(32));
}

function validateTitle($Title)
{
    if($Title == "")
    {
        return "Title Is Required";
    }

    if(strlen($Title) > 150)
    {
        return "Title must not exceed 150 characters";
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
$NoticeId = 0;
$EditMode = false;

$Message = $_SESSION["notice_message"] ?? "";

unset($_SESSION["notice_message"]);
if(isset($_GET["edit"]))
{
    $NoticeId = (int)$_GET["edit"];

    $notice = $db->getNoticeById($NoticeId, $HrId);

    if($notice)
    {
        $Title = $notice["title"];
        $Description = $notice["description"];
        $EditMode = true;
    }
    else
    {
        $NoticeId = 0;
        $Message = "Notice not found or access denied";
    }
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $token = $_POST["notice_token"] ?? "";

if(!is_string($token) ||
   !hash_equals($_SESSION["notice_token"], $token))
{
    http_response_code(403);
    exit("Invalid form request");
}
if(isset($_POST["delete_notice"]))
{
    $NoticeId = (int)$_POST["delete_notice"];

    if($db->deleteNotice($NoticeId, $HrId))
    {
        $_SESSION["notice_message"] = "Notice deleted successfully";
    }
    else
    {
        $_SESSION["notice_message"] = "Unable to delete notice";
    }

    header("Location: hr_notice.php");
    exit();
}
$NoticeId = (int)($_POST["notice_id"] ?? 0);
$EditMode = $NoticeId > 0;

    $Title = trim($_POST["noticeTitle"] ?? "");
    $Description = trim($_POST["noticeDescription"] ?? "");

    $TitleError = validateTitle($Title);
    $DescriptionError = validateDescription($Description);

   if($TitleError == "" &&
   $DescriptionError == "")
{
    if($db->createNotice($HrId, $Title, $Description))
    {
        $_SESSION["notice_message"] = "Notice published successfully";

        header("Location: hr_notice.php");
        exit();
    }
    else
    {
        $Message = "Failed to publish notice";
    }
}
    
}
$Notices = $db->getNotices();

?>
