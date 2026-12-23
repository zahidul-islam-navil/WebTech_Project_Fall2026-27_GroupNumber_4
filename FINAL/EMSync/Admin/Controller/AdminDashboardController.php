<?php

require_once __DIR__ . "/AdminHelpers.php";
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
          $_SESSION["admin_message"]);

    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}

$Message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);

$Counts = $db->getDashboardCounts();
$DepartmentSummary = $db->getDepartmentTaskSummary();
$OverdueTasks = $db->getOverdueTasks();
$RecentNotices = array_slice($db->getNotices(), 0, 5);

?>
