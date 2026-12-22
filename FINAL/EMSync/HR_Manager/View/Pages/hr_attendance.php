<?php
require_once __DIR__ . "/../../Controller/HR/AttendanceController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Attendance Management - EMSync</title>
         <link rel="stylesheet" href="../Design/hr_css/hr_portal.css">
        <link rel="stylesheet" href="../Design/hr_css/hr_main.css">
    </head>
    <body class="employee_page">

        <nav class="dashboard_nav">
                <div class="dashboard_logo">
    <img src="../Images/ems-logo.jpg" alt="EMSync Logo">
</div>
            <div class="dashboard_links">
                <a href="hr_dashboard.php">Dashboard</a>
                <a href="hr_employee.php">Employees</a>
                <a href="hr_notice.php">Notices</a>
                <a href="hr_leave.php">Leaves</a>
                <a href="hr_attendance.php" class="active">Attendance</a>
                 <a href="hr_requests.php">Requests</a>
                  
                 
                
            </div>
            <div class="dashboard_logout">
                <a href="hr_logout.php">Logout</a>
            </div>
        </nav>

        <main class="employee_main">
            <fieldset class="employee_fieldset">
                <h2>Attendance Management</h2>

              <form method="get" action="">
    <label for="date">Attendance Date</label>

    <input type="date" id="date" name="date"
           value="<?php echo htmlspecialchars($Date); ?>"
           max="<?php echo date("Y-m-d"); ?>" required>

    <button type="submit">View Attendance</button>
</form>

<p class="success">
    <?php echo htmlspecialchars($Message); ?>
</p>

<span class="error">
    <?php echo htmlspecialchars($AttendanceError); ?>
    <?php echo htmlspecialchars($DateError); ?>
</span>

<div class="employee_table">

    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Attendance Status</th>
                <th>Check In</th>
                <th>Check Out</th>
                <th>Action</th>
            </tr>
        </thead>

        <tbody>

            <?php while($Employee = $Attendances->fetch_assoc()) { ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($Employee["name"]); ?>
                    </td>

                    <td>
                        <form method="post" action=""
                              id="attendanceForm<?php echo (int)$Employee["e_id"]; ?>">

                            <input type="hidden" name="attendance_token"
                                   value="<?php echo htmlspecialchars($_SESSION["attendance_token"]); ?>">

                            <input type="hidden" name="e_id"
                                   value="<?php echo (int)$Employee["e_id"]; ?>">

                            <input type="hidden" name="attendance_date"
                                   value="<?php echo htmlspecialchars($Date); ?>">

                            <select name="attendance" required>

                                <option value="">Select Status</option>

                                <option value="Present"
                                    <?php if($Employee["status"] == "Present") echo "selected"; ?>>
                                    Present
                                </option>

                                <option value="Absent"
                                    <?php if($Employee["status"] == "Absent") echo "selected"; ?>>
                                    Absent
                                </option>

                                <option value="Late"
                                    <?php if($Employee["status"] == "Late") echo "selected"; ?>>
                                    Late
                                </option>

                                <option value="On Leave"
                                    <?php if($Employee["status"] == "On Leave") echo "selected"; ?>>
                                    On Leave
                                </option>

                            </select>

                        </form>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($Employee["check_in"] ?? "-"); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($Employee["check_out"] ?? "-"); ?>
                    </td>

                    <td>
                        <?php if($Employee["attendance_id"] != null ||
                                 $Date < date("Y-m-d")) { ?>

                            <button type="submit"
                                    form="attendanceForm<?php echo (int)$Employee["e_id"]; ?>">
                                Update
                            </button>

                        <?php } else { ?>

                            Not Checked In

                        <?php } ?>
                    </td>
                </tr>

            <?php } ?>

            <?php if($Attendances->num_rows == 0) { ?>

                <tr>
                    <td colspan="5">No employees found.</td>
                </tr>

            <?php } ?>

        </tbody>
    </table>
</div>
                 
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
