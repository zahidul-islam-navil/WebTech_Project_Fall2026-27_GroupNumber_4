<?php
session_start();

if(!isset($_SESSION["loged_in"]) || $_SESSION["loged_in"] != true || !isset($_SESSION["employee_id"]))
{
    header("Location: emp_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Attendance</title>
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
            <a href="emp_dashboard.php">Dashboard</a>
            <a href="emp_attendance.php" class="active">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_payslips.php">Payslips</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_performance.php">Performance</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>
    <main>

        <div>
            
            <h2>Today's Attendance</h2>
            <p>
                <b>Attendance Status:</b>
                <b id="attendanceStatus">Not checked in</b>
            </p>

            <div class="attendance-buttons">
                <button type="button" id="checkInButton" class="checkin-button">Check In</button>
                <button type="button" id="checkOutButton" class="checkout-button">Check Out</button>
            </div>
        </div>

        <div>
            <h2>Attendance History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>12 Nov 2026</td>
                        <td>9:00 AM</td>
                        <td>5:00 PM</td>
                        <td>Present</td>
                    </tr>
                    <tr>
                        <td>11 Nov 2026</td>
                        <td>9:10 AM</td>
                        <td>5:00 PM</td>
                        <td>Present</td>
                    </tr>
                    <tr>
                        <td>10 Nov 2026</td>
                        <td>-</td>
                        <td>-</td>
                        <td>On Leave</td>
                    </tr>
                    <tr>
                        <td>09 Nov 2026</td>
                        <td>9:05 AM</td>
                        <td>5:10 PM</td>
                        <td>Present</td>
                    </tr>
                </tbody>
            </table>
        </div>

    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>
