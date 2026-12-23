<?php

require_once __DIR__ . "/AdminHelpers.php";
require_once __DIR__ . "/../Model/admin_db.php";

if(session_status() != PHP_SESSION_ACTIVE)
{
    session_start();
}


// Common Login Check

$DirectController = basename(dirname($_SERVER["SCRIPT_NAME"] ?? "")) == "Controller";
$LoginPage = $DirectController ? "../View/Pages/AdminLogin.php" : "AdminLogin.php";

if(empty($_SESSION["admin_logged_in"]) || empty($_SESSION["admin_id"]))
{
    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}

$db = new Database();

$AdminID = (int)$_SESSION["admin_id"];
$Admin = $db->getAdmin($AdminID);

if(!$Admin)
{
    unset($_SESSION["admin_logged_in"], $_SESSION["admin_id"], $_SESSION["admin_username"],
          $_SESSION["admin_message"]);

    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}

$Message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);


function validateTaskTitle($Title)
{
    if($Title == "")
    {
        return "Task Title Is Required";
    }

    if(mb_strlen($Title) > 150)
    {
        return "Task Title Must Not Exceed 150 Characters";
    }

    return "";
}


function validateTaskDescription($Description)
{
    if($Description == "")
    {
        return "Task Description Is Required";
    }

    if(strlen($Description) > 65000)
    {
        return "Task Description Is Too Long";
    }

    return "";
}


function validateManager($ManagerID, $Managers)
{
    foreach($Managers as $Manager)
    {
        if((int)$Manager["d_id"] == $ManagerID && $ManagerID > 0)
        {
            return "";
        }
    }

    return "Select a Valid Department Manager";
}


function validatePriority($Priority)
{
    if(!in_array($Priority, array("Low", "Medium", "High"), true))
    {
        return "Select a Valid Priority";
    }

    return "";
}


function validateDeadline($Deadline)
{
    $Date = DateTime::createFromFormat("!Y-m-d", $Deadline);

    if(!$Date || $Date->format("Y-m-d") != $Deadline || substr($Deadline, 0, 4) == "0000")
    {
        return "Select a Valid Deadline";
    }

    return "";
}


// Variable Initialization

$Managers = $db->getManagers();
$Departments = array();

foreach($Managers as $Manager)
{
    if(!in_array($Manager["dept"], $Departments, true))
    {
        $Departments[] = $Manager["dept"];
    }
}

$Priorities = array("Low", "Medium", "High");
$Statuses = array("Pending", "Accepted", "In Progress", "Completed");

$DepartmentFilter = adminGet("department");
$StatusFilter = adminGet("status");
$PriorityFilter = adminGet("priority");

if(!in_array($DepartmentFilter, $Departments, true)) $DepartmentFilter = "";
if(!in_array($StatusFilter, $Statuses, true)) $StatusFilter = "";
if(!in_array($PriorityFilter, $Priorities, true)) $PriorityFilter = "";

$TaskID = adminID(adminGet("edit"));
$ManagerID = 0;
$Title = $Description = $Deadline = "";
$Priority = "Medium";

$TitleError = $DescriptionError = $ManagerError = "";
$PriorityError = $DeadlineError = "";


// Load Task for Editing

if($TaskID > 0)
{
    $Task = $db->getManagerTask($TaskID);

    if(!$Task)
    {
        adminRedirect("AdminTasks.php", "Task Not Found");
    }

    $ManagerID = (int)$Task["d_id"];
    $Title = $Task["title"];
    $Description = $Task["description"];
    $Priority = $Task["priority"];
    $Deadline = $Task["deadline"];
}


// Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Action = adminPost("action");
    $TaskID = adminID(adminPost("task_id"));

    if($Action == "delete")
    {
        try
        {
            if($db->deleteManagerTask($TaskID))
            {
                adminRedirect("AdminTasks.php", "Task Deleted Successfully");
            }

            $Message = "Task Not Found";
        }
        catch(mysqli_sql_exception $e)
        {
            if($e->getCode() == 1451)
            {
                $Message = "This Task Has Employee Subtasks and Cannot Be Deleted.";
            }
            else
            {
                $Message = "Task Could Not Be Deleted.";
            }
        }

        $TaskID = 0;
    }

    else if($Action == "save")
    {
        $Title = adminPost("title");
        $Description = adminPost("description");
        $ManagerID = adminID(adminPost("d_id"));
        $Priority = adminPost("priority");
        $Deadline = adminPost("deadline");

        $Task = $TaskID > 0 ? $db->getManagerTask($TaskID) : null;

        if($TaskID > 0 && !$Task)
        {
            adminRedirect("AdminTasks.php", "Task Not Found");
        }

        $TitleError = validateTaskTitle($Title);
        $DescriptionError = validateTaskDescription($Description);
        $ManagerError = validateManager($ManagerID, $Managers);
        $PriorityError = validatePriority($Priority);
        $DeadlineError = validateDeadline($Deadline);

        if($TitleError == "" && $DescriptionError == "" &&
           $ManagerError == "" && $PriorityError == "" && $DeadlineError == "")
        {
            try
            {
                if($TaskID > 0)
                {
                    $Success = $db->updateManagerTask(
                        $TaskID, $ManagerID, $Title, $Description,
                        $Priority, $Deadline
                    );
                }
                else
                {
                    $Success = $db->createManagerTask(
                        $AdminID, $ManagerID, $Title, $Description,
                        $Priority, $Deadline
                    );
                }

                if($Success)
                {
                    adminRedirect("AdminTasks.php", $TaskID > 0 ?
                        "Task Updated Successfully" : "Task Assigned Successfully");
                }

                $Message = "Task Could Not Be Updated. A Started Task Cannot Be Reassigned.";
            }
            catch(mysqli_sql_exception $e)
            {
                $Message = "Task Could Not Be Saved. Please Try Again.";
            }
        }
    }
}

$TaskList = $db->getManagerTasks($DepartmentFilter, $StatusFilter, $PriorityFilter);

?>
