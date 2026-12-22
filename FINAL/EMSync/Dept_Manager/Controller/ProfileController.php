<?php
session_start();
require_once __DIR__ . "/../Model/db.php";

// Check whether the user is logged in
if (empty($_SESSION["logged_in"]) || empty($_SESSION["user_id"]))
{
    header("Location: Login.php");
    exit();
}

$userId = (int) $_SESSION["user_id"];
$db = new Database();
$User = $db->getUserById($userId);

if (!$User)
{
    session_unset();
    session_destroy();
    header("Location: Login.php");
    exit();
}

$allowedDepts = array(
    "Software Engineering",
    "DevOps",
    "Software Quality Assurance",
    "Cybersecurity & SecOps"
);

// Validation functions
function validateDepartment($newDept, $currentDept, $allowedDepts)
{
    if ($newDept == "")
        {return "Please select a department";}
    if (!in_array($newDept, $allowedDepts, true)) 
        {return "Please select a valid department";}
    if ($newDept == $currentDept) 
        {return "This is already your current department";}
    return "";
}

function validateCurrentPassword($currPassword, $hashedPassword)
{
    if ($currPassword == "") 
        {return "Please enter your current password";}
    if (!password_verify($currPassword, $hashedPassword)) 
        {return "Current password is incorrect";}
    return "";
}

function validateNewPassword($newPassword)
{
    if ($newPassword == "") 
        {return "Please enter a new password";}
    if (strlen($newPassword) < 8) 
        {return "Password must be at least 8 characters";}
    if (!preg_match("/[A-Z]/", $newPassword)) 
        {return "Password needs at least one uppercase letter";}
    if (!preg_match("/[a-z]/", $newPassword)) 
        {return "Password needs at least one lowercase letter";}
    if (!preg_match("/[0-9]/", $newPassword)) 
        {return "Password needs at least one number";}
    return "";
}

function validateConfirmPassword($newPassword, $confirmNewPassword)
{
    if ($confirmNewPassword == "") 
        {return "Please confirm your new password";}
    if ($newPassword !== $confirmNewPassword) 
        {return "Passwords do not match";}
    return "";
}

function validateButton($buttonName)
{
    return isset($_POST[$buttonName]);
}


$name = $User["name"];
$username = $User["username"];
$email = $User["email"];
$phone = $User["phone"];
$gender = $User["gender"];
$dept = $User["dept"];

$NewDeptError = $DeptMessage = "";
$CurrPasswordError = $NewPasswordError = $ConfirmNewPasswordError = $PasswordMessage = "";
$DeleteMessage = "";
// Process forms
if ($_SERVER["REQUEST_METHOD"] == "POST")
{
    // Change department
    if (validateButton("changeDept"))
    {
        $newDept = trim($_POST["newDept"] ?? "");
        $NewDeptError = validateDepartment($newDept, $dept, $allowedDepts);

        if ($NewDeptError == "")
        {
            if ($db->updateDepartment($userId, $newDept))
            {
                $dept = $_SESSION["dept"] = $newDept;
                $DeptMessage = "Department updated successfully";
            }
            else
            {
                $DeptMessage = "Department update failed. Please try again";
            }
        }
    }

    // Change password
    if (validateButton("changePassword"))
    {
        $currPassword = $_POST["currPassword"] ?? "";
        $newPassword = $_POST["newPassword"] ?? "";
        $confirmNewPassword = $_POST["confirmNewPassword"] ?? "";

        $CurrPasswordError = validateCurrentPassword($currPassword, $User["password"]);
        $NewPasswordError = validateNewPassword($newPassword);
        $ConfirmNewPasswordError = validateConfirmPassword($newPassword, $confirmNewPassword);

        if ($CurrPasswordError == "" && $NewPasswordError == "" && $ConfirmNewPasswordError == "")
        {
            if ($db->updatePassword($userId, $newPassword))
            {
                $PasswordMessage = "Password changed successfully";
            }
            else
            {
                $PasswordMessage = "Password change failed. Please try again";
            }
        }
    }

    // Delete account
    if (validateButton("deleteAccount"))
    {
        if ($db->deleteEmployee($username))
        {
            session_unset();
            session_destroy();
            setcookie("remember_user", "", time() - 86400, "/");
            header("Location: Login.php");
            exit();
        }
        else
        {
            $DeleteMessage = "Account Deletion Failed";
        }
    }
}
?>