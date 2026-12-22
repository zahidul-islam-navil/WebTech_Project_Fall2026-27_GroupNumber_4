<?php
session_start();

require_once __DIR__ . "/../../../Model/db.php";

if(!isset($_SESSION["employee_id"]) || !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

$db = new Database();

$user = $db->getEmployee($_SESSION["employee_id"]);

if(!$user)
{
    header("Location: hr_logout.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>HR Dashboard - EMSync</title>
         <link rel="stylesheet" href="../../Design/hr_css/hr_portal.css">
        <link rel="stylesheet" href="../../Design/hr_css/hr_main.css">
        <script src="../../JS/hr_js/hr_main.js" defer></script>
    </head>



    <body>

        <nav class="dashboard_nav">
           <div class="dashboard_logo">
    <img src="../../Images/ems-logo.jpg" alt="EMSync Logo">
</div>
            <div class="dashboard_links">
    <a href="hr_dashboard.php" class="active">Dashboard</a>
    <a href="hr_employee.php">Employees</a>
    <a href="hr_notice.php">Notices</a>
    <a href="hr_leave.php">Leave</a>
    <a href="hr_attendance.php">Attendance</a>
    <a href="hr_recruitment.php">Recruitment</a>
</div>
            <div class="dashboard_logout">
               <a href="hr_logout.php">Logout</a>
            </div>
        </nav>

        <main class="dashboard_main">
            <fieldset class="dashboard_fieldset">
                <div class="hr_profile">
                    <div class="profile_image">
                        <img src="../../Images/HR.jpg" alt="HR Profile Picture">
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
                        <h2>50</h2>
                    </div>
                    <div class="summary_box">
                        <h3>Pending Leaves</h3>
                        <h2>05</h2>
                    </div>
                    <div class="summary_box">
                        <h3>Active Notices</h3>
                        <h2>03</h2>
                    </div>
                    <div class="summary_box">
                        <h3>Candidates</h3>
                        <h2>08</h2>
                    </div>
                </div>
                <hr>
                <div class="hr_reports">
                    <h2>HR Reports (Sample Data) </h2>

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
                                <td>42</td>
                            </tr>

                            <tr>
                                <td>Absent Today</td>
                                <td>08</td>
                            </tr>

                            <tr>
                                <td>Approved Leaves</td>
                                <td>12</td>
                            </tr>

                            <tr>
                                <td>Hired Candidates</td>
                                <td>03</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <hr>
                <div class="recent_activities">
                    <h2>Recent Activities</h2>

                    <table>
                        <thead>

                            <tr>
                                <th>Activity</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>

                            <tr>
                                <td>Rahim - Leave Request</td>
                                <td>Pending</td>
                            </tr>

                            <tr>
                                <td>Company Notice</td>
                                <td>Published</td>
                            </tr>

                            <tr>
                                <td>Tanvir - Recruitment</td>
                                <td>Shortlisted</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </fieldset>
        </main>

        <footer> EMSync &copy; 2026</footer>
    </body>
</html>
