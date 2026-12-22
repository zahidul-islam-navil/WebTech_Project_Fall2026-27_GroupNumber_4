<?php
include "../../Controller/DashboardController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Department Manager</title>
    <link rel="stylesheet" href="../Design/Dashboard.css">
    <script src="../../Controller/dashboard.js" defer></script>
</head>
<body class="team-lead">

    <header class="page-header">
        <div class="logo">
            <img src="../img/ems-logo.jpg" alt="EMSync Logo" height="50" width="50">
            <h3>EMSync (Employee Management System)</h3>
        </div>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="Dashboard.php" class="active">Dashboard</a>
            <a href="Tasks.php">Task Board</a>
            <a href="HRRequests.php">HR Requests</a>
            <a href="Notices.php">Notices</a>
            <a href="Profile.php">My Profile</a>
            <a href="../../Controller/LogoutController.php" id="logout">Log Out</a>
        </div>
    </nav>

    <main>
        <!-- Welcome Section -->
        <div class="welcome">
            <div>
                <h1>Welcome, <?php echo htmlspecialchars($name); ?></h1>
                <p><b>Department:</b> <?php echo htmlspecialchars($dept); ?></p>
                <p><b>Role:</b> Department Manager</p>
            </div>
        </div>

        <!-- Notice Board -->
        <div class="card-section">
            <div class="section-title">
                <h2>Notice Board</h2>
                <a href="Notices.php">View All</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Title</th>
                        <th>Notice Details</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($noticeList)) { ?>
                        <?php foreach ($noticeList as $notice) { ?>
                            <tr>
                                <td><b><?php echo htmlspecialchars($notice["title"]); ?></b></td>
                                <td><?php echo htmlspecialchars($notice["description"]); ?></td>
                            </tr>
                        <?php } ?>
                    <?php } else { ?>
                        <tr>
                            <td colspan="2" class="empty-msg">No notices available right now.</td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>
    </main>

    <div class="footer">
        <h5>Created By MD Afsan Abid</h5>
    </div>

</body>
</html>