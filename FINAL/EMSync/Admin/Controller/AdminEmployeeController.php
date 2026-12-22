
<?php

require_once __DIR__ . "/AdminAuthController.php";

$Search = mb_substr(adminGet("search"), 0, 100);
$Department = adminGet("department");
$Position = adminGet("position");

$Departments = $db->getEmployeeDepartments();
$Positions = $db->getEmployeePositions();

if(!in_array($Department, $Departments, true))
{
    $Department = "";
}

if(!in_array($Position, $Positions, true))
{
    $Position = "";
}

$EmployeeList = $db->getEmployees($Search, $Department, $Position);

?>
