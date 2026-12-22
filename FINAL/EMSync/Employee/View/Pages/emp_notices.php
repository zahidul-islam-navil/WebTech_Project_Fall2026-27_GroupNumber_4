<?php
include "../../Controller/NoticeController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Notices</title>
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
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_notices.php" class="active">Notices</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>
    
    <main>
        <div>
            <?php
            while($row = $Notices->fetch_assoc())
            {
            ?>
                <div class="notice">
                    <h2><?php echo htmlspecialchars($row["title"]); ?></h2>
                    <p><?php echo htmlspecialchars($row["description"]); ?></p>
                    <p class="subtext"><?php echo $row["created_at"]; ?></p>
                </div>
            <?php
            }
            ?>
        </div>
    </main>
</body>
</html>
