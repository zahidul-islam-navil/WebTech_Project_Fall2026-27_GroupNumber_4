<?php
include "../../../Controller/employee/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <link rel="stylesheet" href="../../Design/employee/emp_main.css">
    <script src="../../JS/employee/emp_main.js" defer></script>
</head>
<body>
    <header class="page-header">
        <div class="logo">
            <img src="../../Images/ems-logo.jpg" height="60" width="60">
            <h3>EMSync</h3>
        </div>
        <button type="button" id="logoutButton" class="logout-button">Logout</button>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="emp_dashboard.php" class="active">Dashboard</a>
            <a href="emp_attendance.php">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_payslips.php">Payslips</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_performance.php">Performance</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>

    <main>
        <div class="overview">
            <div class="info-rows">
                <div>
                    <h3>Today's Attendance</h3>
                    <h2 id="dashboardAttendance">Not Checked In</h2>
                    <a href="emp_attendance.php">View Attendance</a>
                </div>

                <div>
                    <h3>Available Leave</h3>
                    <h2>12 Days</h2>
                    <a href="emp_leave.php">View Leave</a>
                </div>

                <div>
                    <h3>Assigned Tasks</h3>
                    <h2>3 Tasks</h2>
                    <a href="emp_tasks.php">View Tasks</a>
                </div>

                <div>
                    <h3>Latest Payslip</h3>
                    <h2>October 2026</h2>
                    <button type="button">Download</button>
                </div>
            </div>
        </div>

        <div class="welcome">
            <div>
                <h1>Welcome, <?php echo htmlspecialchars($User["name"]); ?></h1>
                <p><b>Employee ID:</b> <?php echo htmlspecialchars($User["employee_id"]); ?></p>
                <p><b>Department:</b> <?php echo htmlspecialchars($User["department"]); ?></p>
                <p><b>Position:</b> <?php echo htmlspecialchars($User["position"]); ?></p>
        
                <div class="attendance-buttons">
                    <button type="button" id="checkInButton" class="checkin-button">Check In</button>
                    <button type="button" id="checkOutButton" class="checkout-button">Check Out</button>
                </div>
            </div>
        
            <div class="employee-image">
                <img src="../../Images/employee.png">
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
                    <tr>
                        <td>Check website forms</td>
                        <td>20 Nov 2026</td>
                        <td>In Progress</td>
                    </tr>
                    <tr>
                        <td>Update employee information page</td>
                        <td>24 Nov 2026</td>
                        <td>Pending</td>
                    </tr>
                </tbody>
            </table>
        </div>

        <div>
            <div class="section-title">
                <h2>Latest Notice</h2>
                <a href="emp_notices.php">View All</a>
            </div>

            <p><b>Attendance Reminder</b></p>
            <p>All employees are requested to check their attendance records by the end of November.</p>
            <p class="subtext">HR Department - 15 Nov 2026</p>
        </div>

    </main>

    <footer>EMSync &copy; 2026</footer>
</body>
</html>