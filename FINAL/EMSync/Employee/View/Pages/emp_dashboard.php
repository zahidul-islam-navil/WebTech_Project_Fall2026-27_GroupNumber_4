<?php
include "../../Controller/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../Design/emp_main.css">
    <script src="../JS/emp_main.js" defer></script>
</head>
<body>
    <header class="page-header">
        <div class="logo">
            <img src="../Images/ems-logo.jpg" height="60" width="60">
            <h3>EMSync</h3>
        </div>
        <a href="../../Controller/LogoutController.php" class="logout-button">Logout</a>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="emp_dashboard.php" class="active">Dashboard</a>
            <a href="emp_attendance.php">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>

    <main>
        <div class="overview">
            <div class="info-rows">
                <div>
                    <h3>Today's Attendance</h3>
                    <h2>
                        <?php
                        if(!$TodayAttendance)
                        {
                            echo "Not Checked In";
                        }
                        else if($TodayAttendance["check_out"] != NULL)
                        {
                            echo "Checked Out";
                        }
                        else if($TodayAttendance["check_in"] != NULL)
                        {
                            echo "Checked In";
                        }
                        else
                        {
                            echo $TodayAttendance["status"];
                        }
                        ?>
                    </h2>
                    <a href="emp_attendance.php">View Attendance</a>
                </div>

                <div>
                    <h3>Pending Leave Requests</h3>
                    <h2><?php echo $PendingLeaveCount; ?> Requests</h2>
                    <a href="emp_leave.php">View Leave</a>
                </div>

                <div>
                    <h3>Assigned Tasks</h3>
                    <h2><?php echo $TaskCount; ?> Tasks</h2>
                    <a href="emp_tasks.php">View Tasks</a>
                </div>
            </div>
        </div>

        <div class="welcome">
            <div>
                <h1>Welcome, <?php echo htmlspecialchars($User["name"]); ?></h1>
                <p><b>Employee ID:</b> <?php echo htmlspecialchars($User["employee_id"]); ?></p>
                <p><b>Department:</b> <?php echo htmlspecialchars($User["department"]); ?></p>
                <p><b>Position:</b> <?php echo htmlspecialchars($User["position"]); ?></p>

            </div>
        
            <div class="employee-image">
                <img src="../Images/employee.png">
            </div>
        </div>

        <div>
            <div class="section-title">
                <h2>My Tasks</h2>
                <a href="emp_tasks.php">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Task</th>
                        <th>Deadline</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    while($row = $Tasks->fetch_assoc())
                    {
                    ?>
                        <tr>
                            <td><?php echo htmlspecialchars($row["title"]); ?></td>
                            <td><?php echo $row["deadline"]; ?></td>
                            <td><?php echo $row["status"]; ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

        <div>
            <div class="section-title">
                <h2>Latest Notice</h2>
                <a href="emp_notices.php">View All</a>
            </div>
            <?php
            if($LatestNotice)
            {
            ?>
                <p><b><?php echo htmlspecialchars($LatestNotice["title"]); ?></b></p>
                <p><?php echo htmlspecialchars($LatestNotice["description"]); ?></p>
                <p class="subtext"><?php echo $LatestNotice["created_at"]; ?></p>
            <?php
            }
            else
            {
                echo "No Notices Available";
            }
            ?>
        </div>

    </main>

</body>
</html>