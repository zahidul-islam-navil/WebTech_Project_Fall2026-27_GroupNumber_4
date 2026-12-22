<?php
include "../../Controller/TaskController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Task Board - Department Manager</title>

    <link rel="stylesheet" href="../design/Profile.css">
</head>

<body class="team-lead">

    <div class="container">

        <div class="header">
            <img src="../img/ems-logo.jpg" alt="EMS Logo" id="logo">
            <h1>EMSync (Employee Management System)</h1>
        </div>


        <div class="topnav">
            <a href="Dashboard.php">Dashboard</a>
            <a href="Tasks.php" class="active">Task Board</a>
            <a href="HRRequests.php">HR Requests</a>
            <a href="Notices.php">Notices</a>
            <a href="Profile.php">My Profile</a>

            <a href="../../Controller/LogoutController.php"
               style="float: right;">
                Log Out
            </a>
        </div>

        <br>


        <!-- Admin Given Tasks -->
        <div class="dashboard-section">

            <fieldset id="admin-tasks">
                <legend>Admin Given Tasks</legend>

                <table border="1" id="tasks">
                    <tr>
                        <th>Task ID</th>
                        <th>Task Title</th>
                        <th>Priority</th>
                        <th>Due Date</th>
                        <th>Current Status</th>
                        <th>Change Status</th>
                        <th>Action</th>
                    </tr>

                    <?php if (!empty($taskList)) { ?>

                        <?php foreach ($taskList as $task) { ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($task["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($task["title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($task["priority"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($task["due_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($task["status"]); ?>
                                </td>

                                <td>
                                    <select name="status"
                                            form="status-<?php echo htmlspecialchars($task["id"]); ?>"
                                            aria-label="New status of task <?php echo htmlspecialchars($task["id"]); ?>">
                                        <?php foreach ($statusList as $status) { ?>
                                            <option value="<?php echo htmlspecialchars($status); ?>"
                                                <?php if ($task["status"] === $status) echo "selected"; ?>>
                                                <?php echo htmlspecialchars($status); ?>
                                            </option>
                                        <?php } ?>
                                    </select>
                                </td>

                                <td>
                                    <form method="post" action="" id="status-<?php echo htmlspecialchars($task["id"]); ?>">
                                        <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["task_token"]); ?>">
                                        <input type="hidden" name="task_id" value="<?php echo htmlspecialchars($task["id"]); ?>">
                                        <input type="submit" name="updateStatus" value="Update">
                                    </form>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="7">No tasks available.</td>
                        </tr>

                    <?php } ?>
                </table>

                <p><?php echo htmlspecialchars($StatusMessage); ?></p>
            </fieldset>

        </div>


        <!-- Task Assignment -->
        <div class="dashboard-section">

            <form method="post" action="">
                <input type="hidden" name="csrf_token" value="<?php echo htmlspecialchars($_SESSION["task_token"]); ?>">

                <fieldset id="sub-tasks">
                    <legend>Task Board</legend>

                    <table>

                        <tr>
                            <td>
                                <label for="adminTask">Tasks:</label>
                            </td>

                            <td>
                                <select id="adminTask" name="adminTask">
                                    <option value="">Select an Admin task</option>

                                    <?php foreach ($taskList as $task) { ?>
                                        <option
                                            value="<?php echo htmlspecialchars($task["id"]); ?>"
                                            <?php if ($adminTask == $task["id"]) echo "selected"; ?>>

                                            <?php
                                            echo htmlspecialchars(
                                                $task["id"] . " - " . $task["title"]
                                            );
                                            ?>
                                        </option>
                                    <?php } ?>
                                </select>

                                <p class="error" id="AdminTaskError">
                                    <?php echo htmlspecialchars($AdminTaskError); ?>
                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <label for="assignMember">
                                    Assign To Member:
                                </label>
                            </td>

                            <td>
                                <select id="assignMember" name="assignMember">
                                    <option value="">Select Team Member</option>

                                    <?php foreach ($memberList as $member) { ?>
                                        <option
                                            value="<?php echo htmlspecialchars($member["id"]); ?>"
                                            <?php if ($assignMember == $member["id"]) echo "selected"; ?>>

                                            <?php
                                            echo htmlspecialchars(
                                                $member["name"] . " (" . $member["designation"] . ")"
                                            );
                                            ?>
                                        </option>
                                    <?php } ?>
                                </select>

                                <p class="error" id="AssignMemberError">
                                    <?php echo htmlspecialchars($AssignMemberError); ?>
                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <label for="taskDeadline">Task Deadline:</label>
                            </td>

                            <td>
                                <input type="date"
                                       id="taskDeadline"
                                       name="taskDeadline"
                                       value="<?php echo htmlspecialchars($taskDeadline); ?>">

                                <p class="error" id="DeadlineError">
                                    <?php echo htmlspecialchars($DeadlineError); ?>
                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td><label for="subtaskTitle">Sub-Task Title:</label></td>
                            <td>
                                <input type="text" id="subtaskTitle" name="subtaskTitle" maxlength="150"
                                       value="<?php echo htmlspecialchars($subtaskTitle); ?>">
                                <p class="error"><?php echo htmlspecialchars($TitleError); ?></p>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="taskBreakdown">
                                    Task Description:
                                </label>
                            </td>

                            <td>
                                <textarea
                                    id="taskBreakdown"
                                    name="taskBreakdown"
                                    rows="3"
                                    placeholder="Describe specific deliverables for the member"><?php echo htmlspecialchars($taskBreakdown); ?></textarea>

                                <p class="error" id="BreakdownError">
                                    <?php echo htmlspecialchars($BreakdownError); ?>
                                </p>
                            </td>
                        </tr>

                    </table>

                    <br>

                    <input type="submit"
                           name="assignTask"
                           value="Assign Sub-Task"
                           class="assign-btn">

                    <p><?php echo htmlspecialchars($Message); ?></p>

                </fieldset>

            </form>

        </div>


        <!-- Admin Progress Reporting -->
        <div class="dashboard-section">

            <fieldset id="progress-report">
                <legend>Admin Progress Reporting</legend>

                <table border="1" id="report">
                    <tr>
                        <th>Task ID</th>
                        <th>Title / Sub-Task</th>
                        <th>Assignee</th>
                        <th>Status</th>
                    </tr>

                    <?php if (!empty($progressList)) { ?>

                        <?php foreach ($progressList as $progress) { ?>
                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($progress["id"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($progress["title"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($progress["assignee"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($progress["status"]); ?>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="4">No progress reports available.</td>
                        </tr>

                    <?php } ?>
                </table>

                <p>The table shows the current status of assigned sub-tasks.</p>
            </fieldset>

        </div>

    </div>


    <div class="footer">
        <h6>Created By MD Afsan Abid</h6>
    </div>

</body>
</html>