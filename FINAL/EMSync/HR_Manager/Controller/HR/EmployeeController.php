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

$employees = $db->getAllEmployees();

function validateEmployeeID($EmployeeID)
{
    if($EmployeeID == "")
    {
        return "Employee ID Is Required";
    }

    if(!preg_match("/^EMP-[0-9]{3}$/", $EmployeeID))
    {
        return "Enter an ID like EMP-101";
    }

    return "";
}

function validateName($Name)
{
    if($Name == "")
        {
            return "Name Required";
        }   
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
        {
            return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
        }
    return "";
}

function validateDepartment($Department)
{
    if($Department == "")
    {
        return "Department Is Required";
    }
    if($Department != "HR" && $Department != "IT" && $Department != "Finance" && $Department != "Marketing")
    {
        return "Select a valid Department";
    }
    return "";
}

function validatePosition($Position)
{
    if($Position == "")
    {
        return "Position Is Required";
    }
    return "";
}

$EmployeeID = "";
$Name = "";
$Department = "";
$Position = "";

$EmployeeIDError = "";
$NameError = "";
$DepartmentError = "";
$PositionError = "";
$Message = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EmployeeID = trim($_POST["empid"] ?? "");
    $Name = trim($_POST["empname"] ?? "");
    $Department = trim($_POST["empdepartment"] ?? "");
    $Position = trim($_POST["empposition"] ?? "");

    $EmployeeIDError = validateEmployeeID($EmployeeID);
    $NameError = validateName($Name);
    $DepartmentError = validateDepartment($Department);
    $PositionError = validatePosition($Position);

    if($EmployeeIDError == "" &&
       $NameError == "" &&
       $DepartmentError == "" &&
       $PositionError == "")
    {
        $Message = "Employee validation successful";
    }
}
?>
