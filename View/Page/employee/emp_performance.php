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
    <title>Employee Performance</title>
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
            <a href="emp_payslips.php">Payslips</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_performance.php" class="active">Performance</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>

    <main>

        <div>
            <h2>Latest Review</h2>

            <div class="info-rows">
                <div>
                    <p>Review Period</p>
                    <p><b>July - September 2026</b></p>
                </div>

                <div>
                    <p>Rating</p>
                    <p><b>4 / 5</b></p>
                </div>

                <div>
                    <p>Reviewed By</p>
                    <p><b>Department Manager</b></p>
                </div>
            </div>

            <div class="manager-feedback">
                <h2>Manager Feedback</h2>
                <p>Good progress in assigned tasks. Continue improving documentation and communication.</p>
            </div>
        </div>

    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>
