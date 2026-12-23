<?php
include "../../Controller/AttendanceController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Attendance</title>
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
            <a href="emp_attendance.php" class="active">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>
    <main>

        <div>
            
            <p>
                <b>Attendance Status:</b>
                <b>
                    <?php
                    if(!$TodayAttendance)
                    {
                        echo "Not checked in";
                    }
                    else if($TodayAttendance["check_out"] != NULL)
                    {
                        echo "Checked Out";
                    }
                    else if($TodayAttendance["check_in"] != NULL)
                    {
                        echo "Checked In";
                    }
                    else
                    {
                        echo $TodayAttendance["status"];
                    }
                    ?>
                </b>
            </p>

            <form method="POST" action="">
                <div class="attendance-buttons">
                    <button type="submit" name="checkIn" class="checkin-button">Check In</button>
                    <button type="submit" name="checkOut" class="checkout-button">Check Out</button>
                </div>
            </form>
            <p class="success-message"><?php echo $Success; ?></p>
            <p class="error-message"><?php echo $Error; ?></p>
            
        </div>

        <div>
            <h2>Attendance History</h2>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Check In</th>
                        <th>Check Out</th>
                        <th>Status</th>
                    </tr>
                </thead>
                    <tbody>
                <?php
                while($row = $AttendanceHistory->fetch_assoc())
                    {
                    ?>
                        <tr>
                            <td><?php echo $row["attendance_date"]; ?></td>
                            <td><?php echo $row["check_in"]; ?></td>
                            <td><?php echo $row["check_out"]; ?></td>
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
