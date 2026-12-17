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
    <title>Employee Payslips</title>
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
            <a href="emp_attendance.php">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_payslips.php" class="active">Payslips</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_performance.php">Performance</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>

    <main>
        <h2>Payslip History</h2>
        <table>
            <thead>
                <tr>
                    <th>Month</th>
                    <th>Basic Salary</th>
                    <th>Allowance</th>
                    <th>Deduction</th>
                    <th>Net Salary</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>October 2026</td>
                    <td>৳36,000</td>
                    <td>৳6,000</td>
                    <td>৳2,000</td>
                    <td>৳40,000</td>
                    <td>
                        <button type="button">Download</button>
                    </td>
                </tr>
                <tr>
                    <td>September 2026</td>
                    <td>৳36,000</td>
                    <td>৳6,000</td>
                    <td>৳2,000</td>
                    <td>৳40,000</td>
                    <td>
                        <button type="button">Download</button>
                    </td>
                </tr>
                <tr>
                    <td>August 2026</td>
                    <td>৳36,000</td>
                    <td>৳6,000</td>
                    <td>৳2,000</td>
                    <td>৳40,000</td>
                    <td>
                        <button type="button">Download</button>
                    </td>
                </tr>
            </tbody>
        </table>
    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>
