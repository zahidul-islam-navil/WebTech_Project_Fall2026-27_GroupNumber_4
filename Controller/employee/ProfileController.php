<?php
require_once __DIR__ . "/../../Model/db.php";
session_start();
if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] != true || !isset($_SESSION["employee_id"]))
{
    header("Location: emp_login.php");
    exit();
}
$EmployeeId = $_SESSION["employee_id"];
$db = new Database();
$User = $db->getEmployee($EmployeeId);
if(!$User)
{
    session_unset();
    session_destroy();
    header("Location: emp_login.php");
    exit();
}
//Update Profile Validations
function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Number Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
    {
        return "Address Is Required";
    }
    return "";
}

$Email = $User["email"];
$Phone = $User["phone"];
$Emergency = $User["emergency_contact"];
$Address = $User["address"];

$EmailError = "";
$PhoneError = "";
$EmergencyError = "";
$AddressError = "";

$ProfileMessage = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["updateContact"]))
{
    $Email = trim($_POST["email"] ?? "");
    $Phone = trim($_POST["phone"] ?? "");
    $Emergency = trim($_POST["emergency"] ?? "");
    $Address = trim($_POST["address"] ?? "");

    if($Email == "")
    {
        $Email = $User["email"];
    }
    
    if($Phone == "")
    {
        $Phone = $User["phone"];
    }
    
    if($Emergency == "")
    {
        $Emergency = $User["emergency_contact"];
    }
    
    if($Address == "")
    {
        $Address = $User["address"];
    }

    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $EmergencyError = validatePhone($Emergency);
    $AddressError = validateAddress($Address);

    if($EmailError == "" && $PhoneError == "" && $EmergencyError == "" && $AddressError == "")
    {
        if($db->emailExist($EmployeeId, $Email))
        {
            $EmailError = "Email Already Exists";
        }
        else
        {
            if($db->updateContact($EmployeeId, $Email, $Phone, $Emergency, $Address))
            {
                $ProfileMessage = "Contact Details Updated Successfully";
                $User = $db->getEmployee($EmployeeId);
            }
            else
            {
                $ProfileMessage = "Update Failed, Try Again";
            }
        }
    }
    else
    {
        $ProfileMessage = "Please Correct the Errors Above";
    }
}
//Update Password Validations
?>