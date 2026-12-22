<?php

session_start();
require_once __DIR__ . "/../../Model/db.php";

function validateEmployeeID($EmployeeID)
{
    if($EmployeeID == "")
    {
        return "HR ID Is Required";
    }
    if(!preg_match("/^(EMP|HR)-[0-9]{4}$/", $EmployeeID))
    {
        return "Enter a valid ID (HR-1001 or EMP-1042)";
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
        return "Password must contain uppercase, lowercase, number and special character";
    }
    return "";
}

$EmployeeID = $_COOKIE["remember_user"] ?? "";
$Password = "";
$Remember = isset($_COOKIE["remember_user"]);

$EmployeeIDError = $PasswordError = "";
$LoginMessage = "";

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $EmployeeID = trim($_POST["loginid"] ?? "");
    $Password = $_POST["loginpassword"] ?? "";
    $Remember = isset($_POST["rememberMe"]);

    $EmployeeIDError = validateEmployeeID($EmployeeID);
    $PasswordError = validatePassword($Password);

    if($EmployeeIDError == "" && $PasswordError == "")
    {
        $db = new Database();

        $user = $db->loginUser($EmployeeID, $Password);

       if($user)
{
    session_regenerate_id(true);

    $_SESSION["hr_id"] = (int)$user["id"];
    $_SESSION["hr_id"] = (int)$user["id"];
    $_SESSION["employee_id"] = $user["employee_id"];
    $_SESSION["name"] = $user["name"];
    
            if($Remember)
            {
                setcookie("remember_user", $EmployeeID,
                          time() + (30 * 24 * 60 * 60), "/", "", false, true);
            }
            else
            {
                setcookie("remember_user", "", time() - 3600, "/");
            }

            header("Location: hr_dashboard.php");
            exit();
        }
        else
        {
            $LoginMessage = "Invalid Employee ID or Password";
        }
    }
}
?>