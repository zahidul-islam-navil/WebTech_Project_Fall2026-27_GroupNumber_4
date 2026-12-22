<?php
require_once "../../Controller/AdminTaskController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Task Assignments</title>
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
                <a href="AdminDashboard.php">Dashboard</a>
                <a href="AdminEmployeeDirectory.php">Employee Directory</a>
                <a href="AdminTasks.php" class="active">Task Assignments</a>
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
                <div class="page-header"><h1>Task Assignments</h1></div>

                <?php if($Message != "") { ?>
                    <p role="status"><?php echo adminEscape($Message); ?></p>
                <?php } ?>


                <form method="post" action="AdminTasks.php">
                    <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                    <input type="hidden" name="action" value="save">
                    <input type="hidden" name="task_id" value="<?php echo (int)$TaskID; ?>">

                    <fieldset>
                        <legend><?php echo $TaskID > 0 ? "Edit Department Task" : "Assign New Department Task"; ?></legend>
                        <table class="form-table">
                            <tr>
                                <td><label for="title">Task Title:</label></td>
                                <td>
                                    <input type="text" id="title" name="title" maxlength="150" value="<?php echo adminEscape($Title); ?>">
                                    <span class="nameError"><?php echo adminEscape($TitleError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="description">Description:</label></td>
                                <td>
                                    <textarea id="description" name="description"><?php echo adminEscape($Description); ?></textarea>
                                    <span class="nameError"><?php echo adminEscape($DescriptionError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="manager">Department Manager:</label></td>
                                <td>
                                    <select id="manager" name="d_id">
                                        <option value="">Select Department and Manager</option>
                                        <?php foreach($Managers as $Manager) { ?>
                                            <option value="<?php echo (int)$Manager["d_id"]; ?>" <?php if($ManagerID == (int)$Manager["d_id"]) echo "selected"; ?>>
                                                <?php echo adminEscape($Manager["dept"] . " - " . $Manager["name"]); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                    <span class="nameError"><?php echo adminEscape($ManagerError); ?></span>
                                    <?php if(empty($Managers)) { ?>
                                        <p class="hint">A department manager must register before a task can be assigned.</p>
                                    <?php } ?>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="priority">Priority:</label></td>
                                <td>
                                    <select id="priority" name="priority">
                                        <?php foreach($Priorities as $Item) { ?>
                                            <option value="<?php echo adminEscape($Item); ?>" <?php if($Priority == $Item) echo "selected"; ?>><?php echo adminEscape($Item); ?></option>
                                        <?php } ?>
                                    </select>
                                    <span class="nameError"><?php echo adminEscape($PriorityError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="deadline">Deadline:</label></td>
                                <td>
                                    <input type="date" id="deadline" name="deadline" value="<?php echo adminEscape($Deadline); ?>">
                                    <span class="nameError"><?php echo adminEscape($DeadlineError); ?></span>
                                </td>
                            </tr>
                        </table>
                        <div class="form-buttons">
                            <input type="submit" value="<?php echo $TaskID > 0 ? "Save Changes" : "Assign Task"; ?>">
                            <?php if($TaskID > 0) { ?>
                                <a href="AdminTasks.php" class="btn-primary">Cancel Edit</a>
                            <?php } else { ?>
                                <input type="reset" value="Reset">
                            <?php } ?>
                        </div>
                    </fieldset>
                </form>

                <div class="table-card">
                    <div class="table-toolbar">
                        <strong>Manager Task Tracking</strong>
                        <form method="get" action="AdminTasks.php" class="table-filters">
                            <label for="department_filter">Department:</label>
                            <select id="department_filter" name="department">
                                <option value="">All</option>
                                <?php foreach($Departments as $Item) { ?>
                                    <option value="<?php echo adminEscape($Item); ?>" <?php if($DepartmentFilter == $Item) echo "selected"; ?>><?php echo adminEscape($Item); ?></option>
                                <?php } ?>
                            </select>
                            <label for="status_filter">Status:</label>
                            <select id="status_filter" name="status">
                                <option value="">All</option>
                                <?php foreach($Statuses as $Item) { ?>
                                    <option value="<?php echo adminEscape($Item); ?>" <?php if($StatusFilter == $Item) echo "selected"; ?>><?php echo adminEscape($Item); ?></option>
                                <?php } ?>
                            </select>
                            <label for="priority_filter">Priority:</label>
                            <select id="priority_filter" name="priority">
                                <option value="">All</option>
                                <?php foreach($Priorities as $Item) { ?>
                                    <option value="<?php echo adminEscape($Item); ?>" <?php if($PriorityFilter == $Item) echo "selected"; ?>><?php echo adminEscape($Item); ?></option>
                                <?php } ?>
                            </select>
                            <input type="submit" value="Filter" class="btn-sm">
                            <a href="AdminTasks.php">Clear</a>
                        </form>
                    </div>
                    <table class="data-table">
                        <tr>
                            <th>Task</th>
                            <th>Department / Manager</th>
                            <th>Priority</th>
                            <th>Deadline</th>
                            <th>Status</th>
                            <th>Progress Report</th>
                            <th>Actions</th>
                        </tr>
                        <?php if(empty($TaskList)) { ?>
                            <tr><td colspan="7">No manager tasks found.</td></tr>
                        <?php } ?>
                        <?php foreach($TaskList as $Task) { ?>
                            <tr>
                                <td>
                                    <strong><?php echo adminEscape($Task["title"]); ?></strong>
                                    <p><?php echo nl2br(adminEscape($Task["description"])); ?></p>
                                </td>
                                <td><?php echo adminEscape($Task["department"]); ?><br><?php echo adminEscape($Task["manager_name"]); ?></td>
                                <td><?php echo adminEscape($Task["priority"]); ?></td>
                                <td><?php echo adminEscape($Task["deadline"]); ?></td>
                                <td>
                                    <?php echo adminEscape($Task["status"]); ?>
                                    <?php if($Task["status"] != "Completed" && $Task["deadline"] < date("Y-m-d")) { ?>
                                        <p class="nameError">Overdue</p>
                                    <?php } ?>
                                </td>
                                <td><?php echo $Task["progress_report"] ? nl2br(adminEscape($Task["progress_report"])) : "No report submitted"; ?></td>
                                <td>
                                    <a href="AdminTasks.php?edit=<?php echo (int)$Task["task_id"]; ?>" class="btn-primary btn-sm">Edit</a>
                                    <form method="post" action="AdminTasks.php" onsubmit="return confirm('Delete this task?');">
                                        <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                                        <input type="hidden" name="action" value="delete">
                                        <input type="hidden" name="task_id" value="<?php echo (int)$Task["task_id"]; ?>">
                                        <input type="submit" value="Delete" class="btn-sm">
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
