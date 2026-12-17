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
?>