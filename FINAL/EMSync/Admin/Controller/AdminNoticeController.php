<?php

require_once __DIR__ . "/AdminAuthController.php";


function validateNoticeTitle($Title)
{
    if($Title == "")
    {
        return "Notice Title Is Required";
    }

    if(mb_strlen($Title) > 150)
    {
        return "Notice Title Must Not Exceed 150 Characters";
    }

    return "";
}


function validateNoticeDescription($Description)
{
    if($Description == "")
    {
        return "Notice Description Is Required";
    }

    if(strlen($Description) > 65000)
    {
        return "Notice Description Is Too Long";
    }

    return "";
}


// Variable Initialization

$NoticeID = adminID(adminGet("edit"));
$Title = $Description = "";
$TitleError = $DescriptionError = "";


// Load Only the Logged-in Admin's Notice for Editing

if($NoticeID > 0)
{
    $Notice = $db->getAdminNotice($NoticeID, $AdminID);

    if(!$Notice)
    {
        adminRedirect("AdminNotices.php", "Notice Not Found or You Do Not Own It");
    }

    $Title = $Notice["title"];
    $Description = $Notice["description"];
}


// Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Action = adminPost("action");
    $NoticeID = adminID(adminPost("notice_id"));

    if(!adminValidToken())
    {
        $Message = "Invalid Request. Please Try Again.";
    }

    else if($Action == "delete")
    {
        try
        {
            if($db->deleteNotice($NoticeID, $AdminID))
            {
                adminRedirect("AdminNotices.php", "Notice Deleted Successfully");
            }

            $Message = "Notice Not Found or You Do Not Own It";
        }
        catch(mysqli_sql_exception $e)
        {
            $Message = "Notice Could Not Be Deleted.";
        }

        $NoticeID = 0;
    }

    else if($Action == "save")
    {
        $Title = adminPost("title");
        $Description = adminPost("description");
        $Notice = $NoticeID > 0 ? $db->getAdminNotice($NoticeID, $AdminID) : null;

        if($NoticeID > 0 && !$Notice)
        {
            adminRedirect("AdminNotices.php", "Notice Not Found or You Do Not Own It");
        }

        $TitleError = validateNoticeTitle($Title);
        $DescriptionError = validateNoticeDescription($Description);

        if($TitleError == "" && $DescriptionError == "")
        {
            try
            {
                if($NoticeID > 0)
                {
                    $Success = $db->updateNotice($NoticeID, $AdminID, $Title, $Description);
                }
                else
                {
                    $Success = $db->createNotice($AdminID, $Title, $Description);
                }

                if($Success)
                {
                    adminRedirect("AdminNotices.php", $NoticeID > 0 ?
                        "Notice Updated Successfully" : "Notice Published Successfully");
                }

                $Message = "Notice Could Not Be Saved.";
            }
            catch(mysqli_sql_exception $e)
            {
                $Message = "Notice Could Not Be Saved. Please Try Again.";
            }
        }
    }
}

$NoticeList = $db->getNotices();

?>
