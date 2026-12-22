<?php
require_once "../../Controller/AdminDashboardController.php";

$PageTitle = "Admin Dashboard";
$ActivePage = "dashboard";

include "AdminHeader.php";
?>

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

<?php include "AdminFooter.php"; ?>

