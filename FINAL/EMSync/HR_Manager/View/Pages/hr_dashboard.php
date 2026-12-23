<?php
require_once __DIR__ . "/../../Controller/HR/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HR Dashboard - EMSync</title>
         <link rel="stylesheet" href="../Design/hr_css/hr_portal.css">
        <link rel="stylesheet" href="../Design/hr_css/hr_main.css">
        <script src="../JS/hr_js/hr_main.js" defer></script>
    </head>



    <body>

        <nav class="dashboard_nav">
           <div class="dashboard_logo">
    <img src="../Images/ems-logo.jpg" alt="EMSync Logo">
</div>
            <div class="dashboard_links">
    <a href="hr_dashboard.php" class="active">Dashboard</a>
    <a href="hr_employee.php">Employees</a>
    <a href="hr_notice.php">Notices</a>
    <a href="hr_leave.php">Leave</a>
    <a href="hr_attendance.php">Attendance</a>
    <a href="hr_requests.php">Requests</a>
    
</div>
            <div class="dashboard_logout">
               <a href="hr_logout.php">Logout</a>
            </div>
        </nav>

        <main class="dashboard_main">
            <fieldset class="dashboard_fieldset">
                <div class="hr_profile">
                    <div class="profile_image">
                        <img src="../Images/HR.jpg" alt="HR Profile Picture">
                    </div>
                 <div class="profile_info">
    <h2>Welcome! <?php echo htmlspecialchars($user["name"]); ?></h2>

    <p><strong>HR Manager ID:</strong>
        <?php echo htmlspecialchars($user["employee_id"]); ?>
    </p>

    <p><strong>Department:</strong>
        <?php echo htmlspecialchars($user["department"]); ?>
    </p>

    <p><strong>Role:</strong> Human Resource Manager</p>
</div>
                </div>
                <hr>
                <div class="summary_cards">
    <div class="summary_box">
        <h3>Total Employees</h3>
        <h2><?php echo $TotalEmployees; ?></h2>
    </div>
    <div class="summary_box">
        <h3>Pending Leaves</h3>
        <h2><?php echo $PendingLeaves; ?></h2>
    </div>
    <div class="summary_box">
        <h3>Total Notices</h3>
        <h2><?php echo $TotalNotices; ?></h2>
    </div>
</div>
                <hr>
               <div class="hr_reports">
    <h2>HR Reports</h2>

    <table>
        <thead>
            <tr>
                <th>Report</th>
                <th>Count</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td>Present Today</td>
                <td><?php echo $PresentToday; ?></td>
            </tr>

            <tr>
                <td>Absent Today</td>
                <td><?php echo $AbsentToday; ?></td>
            </tr>

            <tr>
                <td>Approved Leaves</td>
                <td><?php echo $ApprovedLeaves; ?></td>
            </tr>
        </tbody>
    </table>
</div>
            </fieldset>
        </main>

        <footer> EMSync &copy; 2026</footer>
    </body>
</html>
