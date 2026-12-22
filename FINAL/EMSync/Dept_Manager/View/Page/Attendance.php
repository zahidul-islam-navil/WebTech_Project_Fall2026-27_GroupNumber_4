<?php
include "../../Controller/AttendanceController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Attendance &amp; Leaves - Department Manager</title>

    <link rel="stylesheet" href="../Design/Profile.css">
</head>

<body class="team-lead">

    <div class="container">

        <div class="header">
            <img src="../img/ems-logo.jpg" alt="EMS Logo" id="logo">
            <h1>EMSync (Employee Management System)</h1>
        </div>


        <div class="topnav">
            <a href="Dashboard.php">Dashboard</a>

            <a href="Attendance.php" class="active">
                Attendance &amp; Leaves
            </a>

            <a href="Tasks.php">Task Board</a>
            <a href="Performance.php">Performance</a>
            <a href="HRRequests.php">HR Requests</a>
            <a href="Notices.php">Notices</a>
            <a href="Profile.php">My Profile</a>

            <a href="../../Controller/LogoutController.php"
               style="float: right;">
                Log Out
            </a>
        </div>

        <br>

        <p>
            <b>Department:</b>
            <?php echo htmlspecialchars($dept); ?>
        </p>

        <?php if ($Message != "") { ?>
            <p><?php echo htmlspecialchars($Message); ?></p>
        <?php } ?>


        <!-- Team Attendance -->
        <fieldset id="team-attendance">
            <legend>Team Attendance</legend>

            <table border="1" id="attandence">
                <tr>
                    <th>Emp ID</th>
                    <th>Name</th>
                    <th>Designation</th>
                    <th>Daily Status</th>
                </tr>

                <?php if (!empty($attendanceList)) { ?>

                    <?php foreach ($attendanceList as $attendance) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($attendance["employee_id"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($attendance["employee_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($attendance["designation"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($attendance["status"]); ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="4">No attendance records found for today.</td>
                    </tr>

                <?php } ?>
            </table>
        </fieldset>

        <br>


        <!-- Team Leave Requests -->
        <fieldset id="team-leave">
            <legend>Team Leave Requests</legend>

            <table id="leave">
                <tr>
                    <th>Employee</th>
                    <th>Leave Type</th>
                    <th>Duration</th>
                    <th>Reason</th>
                    <th>Status / Decision</th>
                </tr>

                <?php if (!empty($leaveList)) { ?>

                    <?php foreach ($leaveList as $leave) { ?>
                        <tr>
                            <td>
                                <?php echo htmlspecialchars($leave["employee_name"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($leave["leave_type"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($leave["start_date"]); ?>
                                to
                                <?php echo htmlspecialchars($leave["end_date"]); ?>
                            </td>

                            <td>
                                <?php echo htmlspecialchars($leave["reason"]); ?>
                            </td>

                            <td>
                                <?php if ($leave["status"] == "Pending") { ?>

                                    <form method="post" action="">
                                        <input type="hidden"
                                               name="leave_id"
                                               value="<?php echo (int)$leave["leave_id"]; ?>">

                                        <input type="hidden"
                                               name="csrf_token"
                                               value="<?php echo htmlspecialchars($_SESSION["csrf_token"]); ?>">

                                        <button type="submit"
                                                name="decision"
                                                value="Approved">
                                            Approve
                                        </button>

                                        <button type="submit"
                                                name="decision"
                                                value="Rejected">
                                            Reject
                                        </button>
                                    </form>

                                <?php } else { ?>

                                    <?php echo htmlspecialchars($leave["status"]); ?>

                                <?php } ?>
                            </td>
                        </tr>
                    <?php } ?>

                <?php } else { ?>

                    <tr>
                        <td colspan="5">No leave requests found.</td>
                    </tr>

                <?php } ?>
            </table>
        </fieldset>

    </div>

    <div class="footer">
        <h5>Created By MD Afsan Abid</h5>
    </div>

</body>
</html>