<?php

require_once __DIR__ . "/../Model/db.php";

session_start();


// Check whether the user is logged in
if (!isset($_SESSION["logged_in"]) || $_SESSION["logged_in"] != true)
{
    header("Location: Login.php");
    exit();
}


// Profile values
$userId = $_SESSION["user_id"] ?? 0;
$name = "";
$username = "";
$email = "";
$phone = "";
$gender = "";
$dept = "";


// Form errors and messages
$NewDeptError = "";
$DeptMessage = "";

$CurrPasswordError = "";
$NewPasswordError = "";
$ConfirmNewPasswordError = "";
$PasswordMessage = "";
$DeleteMessage = "";

// Connect to the database and get the logged-in user
$db = new Database();
$User = $db->getUserById($userId);

if (!$User)
{
    // The account may have been removed from the database.
    $_SESSION = array();
    session_destroy();

    header("Location: Login.php");
    exit();
}

$name = $User["name"];
$username = $User["username"];
$email = $User["email"];
$phone = $User["phone"];
$gender = $User["gender"];
$dept = $User["dept"];


// Check whether a form was submitted
if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    // Change department
    if (isset($_POST["changeDept"]))
    {
        $newDept = trim($_POST["newDept"] ?? "");

        $allowedDepts = array(
            "Software Engineering",
            "DevOps",
            "Software Quality Assurance",
            "Cybersecurity & SecOps"
        );

        if ($newDept == "")
        {
            $NewDeptError = "Please select a department";
        }
        else if (!in_array($newDept, $allowedDepts, true))
        {
            $NewDeptError = "Please select a valid department";
        }
        else if ($newDept == $dept)
        {
            $NewDeptError = "This is already your current department";
        }

        if ($NewDeptError == "")
        {
            if ($db->updateDepartment($userId, $newDept))
            {
                $dept = $newDept;
                $_SESSION["dept"] = $newDept;

                $DeptMessage = "Department updated successfully";
            }
            else
            {
                $DeptMessage = "Department update failed. Please try again";
            }
        }
    }


    // Change password
    if (isset($_POST["changePassword"]))
    {
        $currPassword = $_POST["currPassword"] ?? "";
        $newPassword = $_POST["newPassword"] ?? "";
        $confirmNewPassword = $_POST["confirmNewPassword"] ?? "";

        if ($currPassword == "")
        {
            $CurrPasswordError = "Please enter your current password";
        }
        else if (!password_verify($currPassword, $User["password"]))
        {
            $CurrPasswordError = "Current password is incorrect";
        }

        if ($newPassword == "")
        {
            $NewPasswordError = "Please enter a new password";
        }
        else if (strlen($newPassword) < 8)
        {
            $NewPasswordError = "Password must be at least 8 characters";
        }
        else if (!preg_match("/[A-Z]/", $newPassword))
        {
            $NewPasswordError = "Password needs at least one uppercase letter";
        }
        else if (!preg_match("/[a-z]/", $newPassword))
        {
            $NewPasswordError = "Password needs at least one lowercase letter";
        }
        else if (!preg_match("/[0-9]/", $newPassword))
        {
            $NewPasswordError = "Password needs at least one number";
        }

        if ($confirmNewPassword == "")
        {
            $ConfirmNewPasswordError = "Please confirm your new password";
        }
        else if ($newPassword !== $confirmNewPassword)
        {
            $ConfirmNewPasswordError = "Passwords do not match";
        }

        if (
            $CurrPasswordError == "" &&
            $NewPasswordError == "" &&
            $ConfirmNewPasswordError == ""
        )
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


    if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["deleteAccount"]))
    {
        if($db->deleteEmployee($username))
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