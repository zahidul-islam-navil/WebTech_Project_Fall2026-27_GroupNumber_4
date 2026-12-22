<?php
include __DIR__ . "/../../../Controller/HR/EmployeeController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Employee Management - EMSync</title>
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
                <a href="hr_employee.php" class="active">Employees</a>
                <a href="hr_notice.php">Notices</a>
                <a href="hr_leave.php">Leave</a>
                <a href="hr_attendance.php">Attendance</a>
                  
                <a href="hr_recruitment.php">Recruitment</a>
                 
            </div>
            <div class="dashboard_logout">
                <a href="hr_login.php">Logout</a>
            </div>
        </nav>

        <main class="employee_main">
            <fieldset class="employee_fieldset">
                <div class="employee_header">
                    <h2>Employee Management</h2>
                </div>
                <div class="employee_table">

                    <table id="employeeTable">
                        <thead>

                            <tr>
                                <th>Employee ID</th>
                                <th>Full Name</th>
                                <th>Department</th>
                                <th>Position</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if($Message != "") { ?>

                            <tr>
                                <td><?php echo htmlspecialchars($EmployeeID); ?></td>
                                <td><?php echo htmlspecialchars($Name); ?></td>
                                <td><?php echo htmlspecialchars($Department); ?></td>
                                <td><?php echo htmlspecialchars($Position); ?></td>
                            </tr>
                            <?php } ?>

                            <tr>
                                <td>EMP-1001</td>
                                <td>Kamal Naser</td>
                                <td>IT</td>
                                <td>Web Developer</td>
                            </tr>

                            <tr>
                                <td>EMP-1002</td>
                                <td>Jamshed Mojumder</td>
                                <td>HR</td>
                                <td>HR Officer</td>
                            </tr>

                            <tr>
                                <td>EMP-1003</td>
                                <td>Tanvir Hasan</td>
                                <td>Finance</td>
                                <td>Accountant</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="employee_form" id="employeeForm">
                    <h2 id="employeeFormTitle">Add Employee</h2>

                    <form method="post" action="">

                        <div class="field">
                            <label for="empid">Employee ID</label>
                            <input type="text" id="empid" name="empid" placeholder="EMP-1004" value="<?php echo htmlspecialchars($EmployeeID); ?>">
                            <span class="error">
                                <?php echo $EmployeeIDError; ?>
                            </span>
                        </div>

                        <div class="field">
                            <label for="empname">Full Name</label>
                            <input type="text" id="empname" name="empname" placeholder="Enter full name" value="<?php echo htmlspecialchars($Name); ?>">
                            <span class="error">
                                <?php echo $NameError; ?>
                            </span>
                        </div>

                        <div class="field">
                            <label for="empdepartment">Department</label>
                            <select id="empdepartment" name="empdepartment">
                                <option value="">Select Department</option>
                                <option value="HR" <?php if($Department == "HR") echo "selected"; ?>>HR</option>
                                <option value="IT" <?php if($Department == "IT") echo "selected"; ?>>IT</option>
                                <option value="Finance" <?php if($Department == "Finance") echo "selected"; ?>>Finance</option>
                                <option value="Marketing" <?php if($Department == "Marketing") echo "selected"; ?>>Marketing</option>
                            </select>
                            <span class="error">
                                <?php echo $DepartmentError; ?>
                            </span>
                        </div>

                        <div class="field">
                            <label for="empposition">Position</label>
                            <input type="text" id="empposition" name="empposition" placeholder="Enter position" value="<?php echo htmlspecialchars($Position); ?>">
                            <span class="error">
                                <?php echo $PositionError; ?>
                            </span>
                        </div>
                        <div class="form_btn">
                        <button type="submit">Validate Employee</button>
                            <button type="reset">Reset</button>
                        </div>
                        <p class="success"><?php echo $Message; ?></p>
                    </form>
                </div>
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
