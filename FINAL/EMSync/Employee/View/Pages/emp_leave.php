<?php
include "../../Controller/LeaveController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Leave</title>
    <link rel="stylesheet" href="../Design/emp_main.css">
    <script src="../JS/emp_main.js" defer></script>
</head>
<body>

    <header class="page-header">
        <div class="logo">
            <img src="../Images/ems-logo.jpg" height="60" width="60">
            <h3>EMSync</h3>
        </div>
        <a href="../../Controller/LogoutController.php" class="logout-button">Logout</a>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="emp_dashboard.php">Dashboard</a>
            <a href="emp_attendance.php">Attendance</a>
            <a href="emp_leave.php" class="active">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>

    <main>

        <div>
            <h2>Apply for Leave</h2>
            <form method="POST" action="" id="leaveForm" onsubmit="return validateLeave()" onreset="clearLeaveErrors()" novalidate>

                <div class="field">
                    <label for="leaveType">Leave Type</label>
                    <select id="leaveType" name="leaveType">
                        <option value="">Choose leave type</option>
                        <option value="Casual Leave">Casual Leave</option>
                        <option value="Medical Leave">Medical Leave</option>
                        <option value="Vacation Leave">Vacation Leave</option>
                    </select>
                    <p id="leaveTypeError" class="error-message"></p>
                </div>
            
                <div class="field">
                    <label for="startDate">Start Date</label>
                    <input type="date" id="startDate" name="startDate">
                    <p id="startDateError" class="error-message"></p>
                </div>
            
                <div class="field">
                    <label for="endDate">End Date</label>
                    <input type="date" id="endDate" name="endDate">
                    <p id="endDateError" class="error-message"></p>
                </div>

                <div class="field">
                    <label for="leaveReason">Reason</label>
                    <textarea id="leaveReason" name="reason" rows="3" placeholder="Enter your reason"></textarea>
                    <p id="leaveReasonError" class="error-message"></p>
                </div>
            
                <p id="leaveMessage" class="success-message"><?php echo $Success; ?></p>
                <p class="error-message"><?php echo $Error; ?></p>
            
                <div class="leave-buttons">
                    <button type="submit">Submit Request</button>
                    <button type="reset" class="clear-button">Clear</button>
                </div>
            
            </form>

        </div>

        <div>
            <h2>My Leave Requests</h2>
            <table>
                <thead>
                    <tr>
                        <th>Leave Type</th>
                        <th>Start</th>
                        <th>End</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody id="leaveHistory">
                    <?php
                    while($row = $LeaveHistory->fetch_assoc())
                    {
                    ?>
                        <tr>
                            <td><?php echo $row["leave_type"]; ?></td>
                            <td><?php echo $row["start_date"]; ?></td>
                            <td><?php echo $row["end_date"]; ?></td>
                            <td><?php echo $row["status"]; ?></td>
                        </tr>
                    <?php
                    }
                    ?>
                </tbody>
            </table>
        </div>

    </main>

</body>
</html>
