<?php

require_once __DIR__ . "/../Model/admin_db.php";

session_start();


function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
    {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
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

    if(!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[_@&$]).{8,}$/', $Password))
    {
        return "Please Follow the Password Rules";
    }

    return "";
}



// Variable Initialization

$UserName = "";
$Password = "";

$UserNameError = "";
$PasswordError = "";

$Message = "";
$Remember = false;



// Check Remember Me Cookie

if(isset($_COOKIE["remember_admin"]))
{
    $UserName = $_COOKIE["remember_admin"];
    $Remember = true;
}



// Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $UserName = trim($_POST["UserName"] ?? "");
    $Password = $_POST["Password"] ?? "";
    $Remember = isset($_POST["remember"]);



    // Validation Function Calls

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);



    // Database Authentication

    if($UserNameError == "" && $PasswordError == "")
    {
        $db = new Database();

        $User = $db->loginUser($UserName, $Password);

        if($User)
        {
            session_regenerate_id(true);

            $_SESSION["admin_logged_in"] = true;
            $_SESSION["admin_username"] = $User["UserName"];
            $_SESSION["admin_id"] = (int)$User["AdminID"];
            $_SESSION["admin_token"] = bin2hex(random_bytes(32));

            $Message = "Logged In Successfully";



            // Remember Me Cookie

            if($Remember)
            {
                setcookie(
                    "remember_admin",
                    $UserName,
                    time() + 86400,
                    "/"
                );
            }

            else
            {
                setcookie(
                    "remember_admin",
                    "",
                    time() - 86400,
                    "/"
                );
            }



            // Redirect to Admin Dashboard
            header("Location: AdminDashboard.php");
            exit();
        }

        else
        {
            $Message = "Invalid Username or Password";
        }
    }

    $Password = "";
}

?>
