<?php
include __DIR__ . "/../../../Controller/HR/LeaveController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Leave Management - EMSync</title>
        <link rel="stylesheet" href="../../Design/hr_css/hr_portal.css">
        <link rel="stylesheet" href="../../Design/hr_css/hr_main.css">
         <script src="../../JS/hr_js/hr_main.js" defer></script>
    </head>
    <body class="employee_page">

<nav class="dashboard_nav">

    <div class="dashboard_logo">
        <img src="../../Images/ems-logo.jpg" alt="EMSync Logo">
    </div>

    <div class="dashboard_links">
        <a href="hr_dashboard.php">Dashboard</a>
        <a href="hr_employee.php">Employees</a>
        <a href="hr_notice.php">Notices</a>
        <a href="hr_leave.php" class="active">Leave</a>
        <a href="hr_attendance.php">Attendance</a>
          
        <a href="hr_recruitment.php">Recruitment</a>
      
    </div>

    <div class="dashboard_logout">
        <a href="hr_login.php">Logout</a>
    </div>

</nav>

        <main class="employee_main">
            <fieldset class="employee_fieldset">
                <h2>Leave Management</h2>

                <form method="post" action="">
                    <div class="employee_table">

                        <table>
                            <thead>

                                <tr>
                                    <th>Employee Name</th>
                                    <th>Leave Type</th>
                                    <th>Number of Days</th>
                                    <th>Medical Report</th>
                                    <th>Decision</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>Kamal Naser</td>
                                    <td>Medical Leave</td>
                                    <td>3 Days</td>
                                    <td>
                                        Report unavailable
                                    </td>
                                    <td>
                                        <select id="leave1" name="leave1">
                                            <option value="Pending" <?php if($Leave1 == "Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Approved" <?php if($Leave1 == "Approved") echo "selected"; ?>>Approved</option>
                                            <option value="Rejected" <?php if($Leave1 == "Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Leave1Error; ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Jamshed Mojumder</td>
                                    <td>Vacation Leave</td>
                                    <td>5 Days</td>
                                    <td>Not Required</td>
                                    <td>
                                        <select id="leave2" name="leave2">
                                            <option value="Pending" <?php if($Leave2 == "Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Approved" <?php if($Leave2 == "Approved") echo "selected"; ?>>Approved</option>
                                            <option value="Rejected" <?php if($Leave2 == "Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Leave2Error; ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Tanvir Hasan</td>
                                    <td>Casual Leave</td>
                                    <td>2 Days</td>
                                    <td>Not Required</td>
                                    <td>
                                        <select id="leave3" name="leave3">
                                            <option value="Pending" <?php if($Leave3 == "Pending") echo "selected"; ?>>Pending</option>
                                            <option value="Approved" <?php if($Leave3 == "Approved") echo "selected"; ?>>Approved</option>
                                            <option value="Rejected" <?php if($Leave3 == "Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Leave3Error; ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <button type="submit">Update Leave</button>
                    <p class="success"><?php echo $Message; ?></p>
                </form>
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
