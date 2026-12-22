<?php
require_once "../../Controller/AdminDashboardController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Admin Dashboard</title>
    <link rel="stylesheet" href="../Design/admin.css">
</head>
<body>
    <div class="admin-shell">
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <img src="../Images/ems-logo.jpg" alt="EMSync" class="sidebar-logo">
                <div class="sidebar-title"><h2>EMSync</h2></div>
            </div>

            <div class="sidebar-menu">
                <a href="AdminDashboard.php" class="active">Dashboard</a>
                <a href="AdminEmployeeDirectory.php">Employee Directory</a>
                <a href="AdminTasks.php">Task Assignments</a>
                <a href="AdminNotices.php">Notice Management</a>
                <a href="AdminProfile.php">My Profile &amp; Security</a>
            </div>

            <div class="sidebar-footer">EMSync &copy; 2026</div>
        </div>

        <div class="admin-main">
            <div class="admin-topbar">
                <div class="topbar-user">
                    <img src="../Images/admin.png" alt="Admin">
                    <strong><?php echo adminEscape($Admin["FullName"]); ?> (Admin)</strong>
                </div>
                <div class="topbar-actions">
                    <form method="post" action="../../Controller/AdminLogoutController.php">
                        <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                        <input type="submit" value="Sign Out" class="logout-btn">
                    </form>
                </div>
            </div>

            <div class="page-content">
                <div class="page-header"><h1>Admin Dashboard</h1></div>

                <?php if($Message != "") { ?>
                    <p role="status"><?php echo adminEscape($Message); ?></p>
                <?php } ?>


                <div class="metrics-grid">
                    <?php
                    $Metrics = array(
                        "Total Employees" => "total_employees",
                        "Department Managers" => "total_managers",
                        "HR Managers" => "total_hr",
                        "Assigned Tasks" => "total_tasks",
                        "Pending Tasks" => "pending_tasks",
                        "Completed Tasks" => "completed_tasks"
                    );
                    foreach($Metrics as $Label => $Key) { ?>
                        <div class="metric-card">
                            <div class="metric-title"><?php echo adminEscape($Label); ?></div>
                            <div class="metric-value"><?php echo (int)$Counts[$Key]; ?></div>
                        </div>
                    <?php } ?>
                </div>

                <fieldset>
                    <legend>Department Task Overview</legend>
                    <table class="data-table">
                        <tr>
                            <th>Department</th>
                            <th>Status Summary</th>
                            <th>Completion</th>
                        </tr>
                        <?php if(empty($DepartmentSummary)) { ?>
                            <tr><td colspan="3">No department managers have registered yet.</td></tr>
                        <?php } ?>
                        <?php foreach($DepartmentSummary as $Department) { ?>
                            <tr>
                                <td><strong><?php echo adminEscape($Department["department"]); ?></strong></td>
                                <td>
                                    <?php echo (int)$Department["completed"]; ?> complete &bull;
                                    <?php echo (int)$Department["open_tasks"]; ?> open
                                </td>
                                <td>
                                    <?php
                                    if((int)$Department["total"] > 0)
                                    {
                                        echo round($Department["completed"] * 100 / $Department["total"]) . "% Complete";
                                    }
                                    else
                                    {
                                        echo "No tasks";
                                    }
                                    ?>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </fieldset>

                <fieldset>
                    <legend>Overdue Manager Tasks (<?php echo (int)$Counts["overdue_tasks"]; ?>)</legend>
                    <table class="data-table">
                        <tr><th>Task</th><th>Manager</th><th>Deadline</th><th>Action</th></tr>
                        <?php if(empty($OverdueTasks)) { ?>
                            <tr><td colspan="4">There are no overdue tasks.</td></tr>
                        <?php } ?>
                        <?php foreach($OverdueTasks as $Task) { ?>
                            <tr>
                                <td><?php echo adminEscape($Task["title"]); ?></td>
                                <td><?php echo adminEscape($Task["manager_name"]); ?></td>
                                <td><?php echo adminEscape($Task["deadline"]); ?></td>
                                <td><a href="AdminTasks.php?edit=<?php echo (int)$Task["task_id"]; ?>" class="btn-primary btn-sm">Review Task</a></td>
                            </tr>
                        <?php } ?>
                    </table>
                    <p><a href="AdminTasks.php" class="btn-primary btn-sm">View All Tasks</a></p>
                </fieldset>

                <fieldset>
                    <legend>Recent Notices</legend>
                    <table class="data-table">
                        <tr><th>Title</th><th>Publisher</th><th>Published On</th></tr>
                        <?php if(empty($RecentNotices)) { ?>
                            <tr><td colspan="3">No notices have been published.</td></tr>
                        <?php } ?>
                        <?php foreach($RecentNotices as $Notice) { ?>
                            <tr>
                                <td><?php echo adminEscape($Notice["title"]); ?></td>
                                <td><?php echo adminEscape($Notice["publisher"]); ?> (<?php echo adminEscape($Notice["publisher_role"]); ?>)</td>
                                <td><?php echo adminEscape($Notice["created_at"]); ?></td>
                            </tr>
                        <?php } ?>
                    </table>
                    <p><a href="AdminNotices.php" class="btn-primary btn-sm">View All Notices</a></p>
                </fieldset>

            </div>
        </div>
    </div>
</body>
</html>
