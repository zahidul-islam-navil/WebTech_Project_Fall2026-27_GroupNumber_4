<?php
require_once __DIR__ . "/../Model/db.php";

session_start();

function validateUserName($UserName)
{
    if ($UserName == "") {
        return "Username Is Required";
    }
    if (!preg_match("/^[A-Za-z][A-Za-z0-9_]{3,14}$/", $UserName)) {
        return "Username must be 4-15 characters starting with a letter";
    }
    return "";
}

function validatePassword($Password)
{
    if ($Password == "") {
        return "Password Is Required";
    }
    if (strlen($Password) < 8) {
        return "Password Must be at least 8 characters";
    }
    if (!preg_match("/[A-Z]/", $Password) || !preg_match("/[a-z]/", $Password) || !preg_match("/[0-9]/", $Password)) {
        return "Password must contain uppercase, lowercase, and a number";
    }
    return "";
}

$UserName = "";
$Password = "";
$UserNameError = "";
$PasswordError = "";
$Message = "";
$Remember = false;

// Check if Remember Me cookie exists
if (isset($_COOKIE["remember_user"])) {
    $UserName = $_COOKIE["remember_user"];
    $Remember = true;
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST") {
    $UserName = trim($_POST["username"] ?? "");
    $Password = $_POST["password"] ?? "";
    $Remember = isset($_POST["remember"]);

    $UserNameError = validateUserName($UserName);
    $PasswordError = validatePassword($Password);

    if ($UserNameError == "" && $PasswordError == "") {
        $db = new Database();
        $User = $db->loginUser($UserName, $Password);

        if ($User)
        {
            session_regenerate_id(true);

            $_SESSION["logged_in"] = true;
            $_SESSION["user_id"] = $User["d_id"];
            $_SESSION["name"] = $User["name"];
            $_SESSION["username"] = $User["username"];
            $_SESSION["dept"] = $User["dept"];

            if ($Remember)
            {
                setcookie("remember_user", $UserName, time() + 86400, "/");
            }
            else
            {
                setcookie("remember_user", "", time() - 86400, "/");
            }

            header("Location: Dashboard.php");
            exit();
        } else {
            $Message = "Invalid Username or Password";
        }
    }
}
?>