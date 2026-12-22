<?php
require_once __DIR__ . "/../../Controller/HR/LeaveController.php";
?>
<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Leave Management - EMSync</title>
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
        <a href="hr_employee.php">Employees</a>
        <a href="hr_notice.php">Notices</a>
        <a href="hr_leave.php" class="active">Leave</a>
        <a href="hr_attendance.php">Attendance</a>
         <a href="hr_requests.php">Requests</a>
          
       
      
    </div>

    <div class="dashboard_logout">
        <a href="hr_logout.php">Logout</a>
    </div>

</nav>

        <main class="employee_main">
            <fieldset class="employee_fieldset">
                <h2>Leave Management</h2>

                <p class="success">
    <?php echo htmlspecialchars($Message); ?>
</p>

<span class="error">
    <?php echo htmlspecialchars($LeaveError); ?>
</span>

<div class="employee_table">

    <table>
        <thead>
            <tr>
                <th>Employee Name</th>
                <th>Leave Type</th>
                <th>Number of Days</th>
                <th>Reason</th>
                <th>Medical Report</th>
                <th>Status</th>
                <th>Decision</th>
            </tr>
        </thead>

        <tbody>

            <?php foreach($Leaves as $Leave) { ?>

                <tr>
                    <td>
                        <?php echo htmlspecialchars($Leave["employee_name"]); ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($Leave["leave_type"]); ?>
                    </td>

                    <td>
                        <?php
                        $StartDate = new DateTime($Leave["start_date"]);
                        $EndDate = new DateTime($Leave["end_date"]);

                        $Days = $StartDate->diff($EndDate)->days + 1;

                        echo $Days . " Days";
                        ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($Leave["reason"]); ?>
                    </td>

                    <td>
                        <?php
                        if(!empty($Leave["medical_report"]))
                        {
                            echo "Report Available";
                        }
                        else if($Leave["leave_type"] == "Medical Leave")
                        {
                            echo "Report Unavailable";
                        }
                        else
                        {
                            echo "Not Required";
                        }
                        ?>
                    </td>

                    <td>
                        <?php echo htmlspecialchars($Leave["status"]); ?>
                    </td>

                    <td>
                        <?php if($Leave["status"] == "Pending") { ?>

                            <form method="post" action="">

                                <input type="hidden" name="leave_token"
                                       value="<?php echo htmlspecialchars($_SESSION["leave_token"]); ?>">

                                <input type="hidden" name="leave_id"
                                       value="<?php echo (int)$Leave["leave_id"]; ?>">

                                <select name="leave" required>
                                    <option value="">Select Decision</option>
                                    <option value="Approved">Approved</option>
                                    <option value="Rejected">Rejected</option>
                                </select>

                                <button type="submit">Update</button>

                            </form>

                        <?php } else { ?>

                            Decision Finalized

                        <?php } ?>
                    </td>
                </tr>

            <?php } ?>

            <?php if(empty($Leaves)) { ?>

                <tr>
                    <td colspan="7">No leave requests found.</td>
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
