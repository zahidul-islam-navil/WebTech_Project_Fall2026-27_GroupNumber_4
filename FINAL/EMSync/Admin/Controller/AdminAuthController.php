<?php

require_once __DIR__ . "/../Model/admin_db.php";

if(session_status() != PHP_SESSION_ACTIVE)
{
    session_start();
}


// Common Login Check

$DirectController = basename(dirname($_SERVER["SCRIPT_NAME"] ?? "")) == "Controller";
$LoginPage = $DirectController ? "../View/Pages/AdminLogin.php" : "AdminLogin.php";

if(empty($_SESSION["admin_logged_in"]) || empty($_SESSION["admin_id"]))
{
    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}

$db = new Database();

$AdminID = (int)$_SESSION["admin_id"];
$Admin = $db->getAdmin($AdminID);

if(!$Admin)
{
    unset($_SESSION["admin_logged_in"], $_SESSION["admin_id"], $_SESSION["admin_username"],
          $_SESSION["admin_token"], $_SESSION["admin_message"]);

    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}


// Token for POST forms

if(empty($_SESSION["admin_token"]))
{
    $_SESSION["admin_token"] = bin2hex(random_bytes(32));
}

$AdminToken = $_SESSION["admin_token"];
$Message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);


function adminPost($Name)
{
    $Value = $_POST[$Name] ?? "";
    return is_string($Value) ? trim($Value) : "";
}


function adminGet($Name)
{
    $Value = $_GET[$Name] ?? "";
    return is_string($Value) ? trim($Value) : "";
}


function adminID($Value)
{
    return ctype_digit($Value) && (int)$Value > 0 ? (int)$Value : 0;
}


function adminValidToken()
{
    $Token = $_POST["csrf_token"] ?? "";

    return is_string($Token) && hash_equals($_SESSION["admin_token"], $Token);
}


function adminRedirect($Page, $Message)
{
    $_SESSION["admin_message"] = $Message;
    header("Location: " . $Page);
    exit();
}


function adminEscape($Value)
{
    return htmlspecialchars((string)$Value, ENT_QUOTES, "UTF-8");
}

?>
