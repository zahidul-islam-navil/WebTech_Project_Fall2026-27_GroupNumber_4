<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

if(!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true || !isset($_SESSION["employee_id"]))
{
    header("Location: emp_login.php");
    exit();
}

$EmployeeId = $_SESSION["employee_id"];
$db = new Database();
$User = $db->getEmployee($EmployeeId);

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
        return "Use a valid Bangladeshi number (01234567890 or +8801234567890)";
    }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
    {
        return "Address Is Required";
    }
    if(strlen($Address) <= 4)
    {
        return "Address Must Be More Than 4 Characters";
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
function validateCurrentPassword($CurrentPassword)
{
    if($CurrentPassword == "")
    {
        return "Current Password Is Required";
    }
    return "";
}

function validateNewPassword($NewPassword)
{
    if($NewPassword == "")
    {
        return "New Password Is Required";
    }
    if(strlen($NewPassword) < 8)
    {
        return "Password Must be at least 8 characters";
    }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $NewPassword))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($NewPassword, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }
    if($NewPassword !== $ConfirmPassword)
    {
        return "Passwords Do Not Match";
    }
    return "";
}

$CurrentPassword = "";
$NewPassword = "";
$ConfirmPassword = "";

$CurrentPasswordError = "";
$NewPasswordError = "";
$ConfirmPasswordError = "";

$PasswordMessage = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["changePassword"]))
{
    $CurrentPassword = $_POST["currentPassword"] ?? "";
    $NewPassword = $_POST["newPassword"] ?? "";
    $ConfirmPassword = $_POST["confirmPassword"] ?? "";

    $CurrentPasswordError = validateCurrentPassword($CurrentPassword);
    $NewPasswordError = validateNewPassword($NewPassword);
    $ConfirmPasswordError = validateConfirmPassword($NewPassword, $ConfirmPassword);

    if($CurrentPasswordError == "" && $NewPasswordError == "" && $ConfirmPasswordError == "")
    {
        if(!$db->loginUser($EmployeeId, $CurrentPassword))
        {
            $CurrentPasswordError = "Current Password Is Incorrect";
        }
        else
        {
            if($db->changePassword($EmployeeId, $NewPassword))
            {
                $PasswordMessage = "Password Changed Successfully";
            }
            else
            {
                $PasswordMessage = "Password Change Failed, Try Again";
            }
        }
    }
    else
    {
        $PasswordMessage = "Please Correct the Errors Above";
    }
}
//Delete Employee Account
$DeleteMessage = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["deleteAccount"]))
{
    if($db->deleteEmployee($EmployeeId))
    {
        session_unset();
        session_destroy();

        setcookie("remember_user", "", time() - 86400, "/");

        header("Location: emp_login.php");
        exit();
    }
    else
    {
        $DeleteMessage = "Account Deletion Failed";
    }
}
?>