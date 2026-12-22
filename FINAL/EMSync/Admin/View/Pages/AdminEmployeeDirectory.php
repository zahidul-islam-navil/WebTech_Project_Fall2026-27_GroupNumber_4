
<?php
require_once "../../Controller/AdminEmployeeController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Employee Directory</title>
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
                <a href="AdminEmployeeDirectory.php" class="active">Employee Directory</a>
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
                <div class="page-header"><h1>Employee Directory</h1></div>

                <?php if($Message != "") { ?>
                    <p role="status"><?php echo adminEscape($Message); ?></p>
                <?php } ?>

                <fieldset>
                    <legend>Search Employees</legend>

                    <form method="get" action="AdminEmployeeDirectory.php">
                        <table class="form-table">
                            <tr>
                                <td><label for="search">Employee Name or ID:</label></td>
                                <td>
                                    <input type="text" name="search" id="search" value="<?php echo adminEscape($Search); ?>" placeholder="Search employees" maxlength="100">
                                </td>
                            </tr>

                            <tr>
                                <td><label for="department">Department:</label></td>
                                <td>
                                    <select name="department" id="department">
                                        <option value="">All Departments</option>

                                        <?php foreach($Departments as $Item) { ?>
                                            <option value="<?php echo adminEscape($Item); ?>" <?php if($Department == $Item) echo "selected"; ?>>
                                                <?php echo adminEscape($Item); ?>
                                            </option>
                                        <?php } ?>

                                    </select>
                                </td>
                            </tr>

                            <tr>
                                <td><label for="position">Position:</label></td>
                                <td>
                                    <select name="position" id="position">
                                        <option value="">All Positions</option>

                                        <?php foreach($Positions as $Item) { ?>
                                            <option value="<?php echo adminEscape($Item); ?>" <?php if($Position == $Item) echo "selected"; ?>>
                                                <?php echo adminEscape($Item); ?>
                                            </option>
                                        <?php } ?>

                                    </select>
                                </td>
                            </tr>
                        </table>

                        <div class="form-buttons">
                            <input type="submit" value="Search">
                            <a href="AdminEmployeeDirectory.php" class="btn-primary">Clear Filters</a>
                        </div>
                    </form>
                </fieldset>

                <div class="table-card">
                    <div class="table-toolbar">
                        <strong>Employee Records</strong>
                        <span><?php echo count($EmployeeList); ?> employee(s)</span>
                    </div>

                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>Employee ID</th>
                                <th>Full Name</th>
                                <th>Department</th>
                                <th>Position</th>
                                <th>Email</th>
                                <th>Phone</th>
                            </tr>
                        </thead>

                        <tbody>
                            <?php if(empty($EmployeeList)) { ?>
                                <tr>
                                    <td colspan="6">No employees found.</td>
                                </tr>
                            <?php } ?>

                            <?php foreach($EmployeeList as $Employee) { ?>
                                <tr>
                                    <td><?php echo adminEscape($Employee["employee_id"]); ?></td>
                                    <td><?php echo adminEscape($Employee["name"]); ?></td>
                                    <td><?php echo adminEscape($Employee["department"]); ?></td>
                                    <td><?php echo adminEscape($Employee["position"]); ?></td>
                                    <td><?php echo adminEscape($Employee["email"]); ?></td>
                                    <td><?php echo adminEscape($Employee["phone"]); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</body>
</html>
