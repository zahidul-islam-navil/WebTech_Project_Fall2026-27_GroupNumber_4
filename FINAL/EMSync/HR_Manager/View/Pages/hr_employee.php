<?php
include __DIR__ . "/../../Controller/HR/EmployeeController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Employee Management - EMSync</title>
          <link rel="stylesheet" href="../Design/hr_css/hr_portal.css">
         <link rel="stylesheet" href="../Design/hr_css/hr_main.css">
    <script src="../JS/hr_js/hr_main.js" defer></script>
    </head>
    <body class="employee_page">

        <nav class="dashboard_nav">
           <div class="dashboard_logo">
    <img src="../Images/ems-logo.jpg" alt="EMSync Logo">
</div>
            <div class="dashboard_links">
                <a href="hr_dashboard.php">Dashboard</a>
                <a href="hr_employee.php" class="active">Employees</a>
                <a href="hr_notice.php">Notices</a>
                <a href="hr_leave.php">Leave</a>
                <a href="hr_attendance.php">Attendance</a>
                   <a href="hr_requests.php">Requests</a>
                
                 
            </div>
            <div class="dashboard_logout">
                <a href="hr_logout.php">Logout</a>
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
                                <th>Action</th>
                            </tr>
                        </thead>
                       <tbody>
    <?php while($employee = $employees->fetch_assoc()) { ?>
        <tr>
            <td><?php echo htmlspecialchars($employee["employee_id"]); ?></td>
            <td><?php echo htmlspecialchars($employee["name"]); ?></td>
            <td><?php echo htmlspecialchars($employee["department"]); ?></td>
            <td><?php echo htmlspecialchars($employee["position"]); ?></td>
            <td>
    <a href="hr_employee.php?edit=<?php echo urlencode($employee["employee_id"]); ?>">
        Edit
    </a>

    <form method="post" action="hr_employee.php"
          onsubmit="return confirm('Are you sure you want to delete this employee?');">

        <input type="hidden" name="employee_token"
               value="<?php echo htmlspecialchars($_SESSION["employee_token"]); ?>">

        <input type="hidden" name="empid"
               value="<?php echo htmlspecialchars($employee["employee_id"]); ?>">

        <input type="hidden" name="action" value="delete">

        <button type="submit">Delete</button>

            </form>
            </td>
              </tr>
            <?php } ?>
            </tbody>
                    </table>
                </div>
                <div class="employee_form" id="employeeForm">
                    <h2 id="employeeFormTitle">
                     <?php echo $EditMode ? "Edit Employee" : "Add Employee"; ?>
                    </h2>

                   <form method="post" action="hr_employee.php">

    <input type="hidden" name="employee_token"
           value="<?php echo htmlspecialchars($_SESSION["employee_token"]); ?>">

    <input type="hidden" name="action"
           value="<?php echo $EditMode ? "update" : "create"; ?>">
                        <div class="field">
                            <label for="empid">Employee ID</label>
                           <input type="text" id="empid" name="empid"
       placeholder="EMP-104"
       value="<?php echo htmlspecialchars($EmployeeID); ?>"
       <?php if($EditMode) echo "readonly"; ?>>
                            <span class="error">
                                <?php echo $EmployeeIDError; ?>
                            </span>
                        </div>

                        <div class="field">
                            <label for="empname">Full Name</label>
                            <input type="text" id="empname" name="empname" placeholder="Enter full name" value="<?php echo htmlspecialchars($Name); ?>">
                            <span class="error">
                                <?php echo htmlspecialchars($NameError); ?>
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
                        <?php if(!$EditMode) { ?>

    <div class="field">
        <label for="email">Email</label>
        <input type="email" id="email" name="email"
               value="<?php echo htmlspecialchars($Email); ?>"
               required>
    </div>

    <div class="field">
        <label for="phone">Phone</label>
        <input type="tel" id="phone" name="phone"
               value="<?php echo htmlspecialchars($Phone); ?>"
               required>
    </div>

    <div class="field">
        <label for="emergency_contact">Emergency Contact</label>
        <input type="tel" id="emergency_contact"
               name="emergency_contact"
               value="<?php echo htmlspecialchars($Emergency); ?>"
               required>
    </div>

    <div class="field">
        <label for="gender">Gender</label>
        <select id="gender" name="gender" required>
            <option value="">Select Gender</option>
            <option value="Male" <?php if($Gender == "Male") echo "selected"; ?>>Male</option>
            <option value="Female" <?php if($Gender == "Female") echo "selected"; ?>>Female</option>
            <option value="Other" <?php if($Gender == "Other") echo "selected"; ?>>Other</option>
        </select>
    </div>

    <div class="field">
        <label for="dob">Date of Birth</label>
        <input type="date" id="dob" name="dob"
               value="<?php echo htmlspecialchars($DOB); ?>"
               required>
    </div>

    <div class="field">
        <label for="blood_group">Blood Group</label>
        <select id="blood_group" name="blood_group" required>

            <option value="">Select Blood Group</option>

            <?php
            $BloodGroups = array("A+", "A-", "B+", "B-",
                                 "AB+", "AB-", "O+", "O-");

            foreach($BloodGroups as $Group)
            {
            ?>
                <option value="<?php echo $Group; ?>"
                    <?php if($BloodGroup == $Group) echo "selected"; ?>>
                    <?php echo $Group; ?>
                </option>
            <?php } ?>

        </select>
    </div>

    <div class="field">
        <label for="address">Address</label>
        <textarea id="address" name="address"
                  required><?php echo htmlspecialchars($Address); ?></textarea>
    </div>

    <div class="field">
        <label for="password">Password</label>
        <input type="password" id="password" name="password"
               minlength="8" autocomplete="new-password" required>
    </div>

          <?php } ?>
          
                     <div class="form_btn">

    <button type="submit">
        <?php echo $EditMode ? "Update Employee" : "Add Employee"; ?>
    </button>

    <?php if($EditMode) { ?>

        <a href="hr_employee.php">Cancel</a>

    <?php } else { ?>

        <button type="reset">Reset</button>

    <?php } ?>

</div>

<p class="success">
    <?php echo htmlspecialchars($Message); ?>
</p>
                    </form>
                </div>
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
