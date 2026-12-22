<?php
include "../../../Controller/HR/AttendanceController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Attendance Management - EMSync</title>
         <link rel="stylesheet" href="../../Design/hr_css/hr_portal.css">
        <link rel="stylesheet" href="../../Design/hr_css/hr_main.css">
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
                <a href="hr_leave.php">Leaves</a>
                <a href="hr_attendance.php" class="active">Attendance</a>
                  
                <a href="hr_recruitment.php">Recruitment</a>
                
            </div>
            <div class="dashboard_logout">
                <a href="hr_login.php">Logout</a>
            </div>
        </nav>

        <main class="employee_main">
            <fieldset class="employee_fieldset">
                <h2>Attendance Management</h2>

                <form method="post" action="">
                    <div class="employee_table">

                        <table>
                            <thead>

                                <tr>
                                    <th>Employee Name</th>
                                    <th>Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>Rahim Ahmed</td>
                                    <td>
                                        <select id="attendance1" name="attendance1">
                                            <option value="present" <?php if($Attendance1 == "present") echo "selected"; ?>>Present</option>
                                            <option value="absent" <?php if($Attendance1 == "absent") echo "selected"; ?>>Absent</option>
                                            <option value="late" <?php if($Attendance1 == "late") echo "selected"; ?>>Late</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Attendance1Error; ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Nusrat Jahan</td>
                                    <td>
                                        <select id="attendance2" name="attendance2">
                                            <option value="present" <?php if($Attendance2 == "present") echo "selected"; ?>>Present</option>
                                            <option value="absent" <?php if($Attendance2 == "absent") echo "selected"; ?>>Absent</option>
                                            <option value="late" <?php if($Attendance2 == "late") echo "selected"; ?>>Late</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Attendance2Error; ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Tanvir Hasan</td>
                                    <td>
                                        <select id="attendance3" name="attendance3">
                                            <option value="present" <?php if($Attendance3 == "present") echo "selected"; ?>>Present</option>
                                            <option value="absent" <?php if($Attendance3 == "absent") echo "selected"; ?>>Absent</option>
                                            <option value="late" <?php if($Attendance3 == "late") echo "selected"; ?>>Late</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Attendance3Error; ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form_btn">
                        <button type="submit">Update Attendance</button>
                    </div>
                    <p class="success"><?php echo $Message; ?></p>
                </form>
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
