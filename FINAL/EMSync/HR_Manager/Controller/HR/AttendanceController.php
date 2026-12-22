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

if(!isset($_SESSION["attendance_token"]))
{
    $_SESSION["attendance_token"] = bin2hex(random_bytes(32));
}

function validateAttendance($Attendance)
{
    if($Attendance == "")
    {
        return "Attendance Is Required";
    }

    if($Attendance != "Present" &&
       $Attendance != "Absent" &&
       $Attendance != "Late" &&
       $Attendance != "On Leave")
    {
        return "Select a valid Attendance";
    }

    return "";
}

function validateDate($Date)
{
    $ValidDate = DateTime::createFromFormat("Y-m-d", $Date);

    if(!$ValidDate || $ValidDate->format("Y-m-d") != $Date)
    {
        return "Select a valid date";
    }

    if($Date > date("Y-m-d"))
    {
        return "Future attendance is not allowed";
    }

    return "";
}

$Date = $_GET["date"] ?? date("Y-m-d");

$AttendanceError = "";
$DateError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Token = $_POST["attendance_token"] ?? "";

    if(!is_string($Token) ||
       !hash_equals($_SESSION["attendance_token"], $Token))
    {
        http_response_code(403);
        exit("Invalid form request");
    }

    $EId = (int)($_POST["e_id"] ?? 0);
    $Date = trim($_POST["attendance_date"] ?? "");
    $Attendance = trim($_POST["attendance"] ?? "");

    $AttendanceError = validateAttendance($Attendance);
    $DateError = validateDate($Date);

    if($EId <= 0)
    {
        $Message = "Invalid employee";
    }
    else if($AttendanceError == "" && $DateError == "")
    {
        if($db->attendanceExists($EId, $Date))
        {
            if($db->updateAttendance($EId, $HrId,
                                     $Date, $Attendance))
            {
                $Message = "Attendance updated successfully";
            }
            else
            {
                $Message = "Failed to update attendance";
            }
        }
        else
        {
            if($Date < date("Y-m-d"))
            {
                if($db->createAttendance($EId, $HrId,
                                         $Date, $Attendance))
                {
                    $Message = "Attendance recorded successfully";
                }
                else
                {
                    $Message = "Failed to record attendance";
                }
            }
            else
            {
                $Message = "Employee has not checked in yet";
            }
        }
    }
}

if(validateDate($Date) != "")
{
    $Date = date("Y-m-d");
}

$Attendances = $db->getAttendance($Date);
?>
