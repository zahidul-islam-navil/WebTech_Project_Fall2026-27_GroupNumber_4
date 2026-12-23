<?php

require_once __DIR__ . "/AdminAuthController.php";

$Counts = $db->getDashboardCounts();
$DepartmentSummary = $db->getDepartmentTaskSummary();
$OverdueTasks = $db->getOverdueTasks();
$RecentNotices = array_slice($db->getNotices(), 0, 5);

?>
