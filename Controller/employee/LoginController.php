<?php
require_once __DIR__ . "/../../Model/db.php";
session_start();
function validateEmployeeId($EmployeeId)
{
    if($EmployeeId == "")
    {
        return "Employee ID Is Required";
    }
    if(!preg_match("/^EMP-\d{3}$/", $EmployeeId))
    {
        return "Employee ID Must be in the format EMP-XXX, where XXX is a three-digit number";
    }
    return "";
}

function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }
    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

$EmployeeId = "";
$Password = "";
$EmployeeIdError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

//check that rememeber selected or not
if(isset($_COOKIE["remember_user"]))
{
    $EmployeeId = $_COOKIE["remember_user"];
    $Remember = true;
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EmployeeId = trim($_POST["loginId"] ?? "");
    $Password = $_POST["loginPassword"] ?? "";
    $Remember = isset($_POST["rememberMe"]);

    $EmployeeIdError = validateEmployeeId($EmployeeId);
    $PasswordError = validatePassword($Password);

    if($EmployeeIdError == "" && $PasswordError == "")
    {
        $db = new Database();
        $User = $db->loginUser($EmployeeId, $Password);

        if($User)
        {
            session_regenerate_id(true);
            $_SESSION["loged_in"] = true;
            $_SESSION["employee_id"] = $EmployeeId;
        
            if($Remember)
            {
                setcookie("remember_user", $EmployeeId, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_user", "", time() - 86400, "/");
            }
        
            header("Location: emp_dashboard.php");
            exit();
        }
        else{
            $Message = "Invalid Employee ID or Password";
        }
    }
}
?>