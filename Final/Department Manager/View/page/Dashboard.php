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
            <img src="../img/ems-logo.jpg"
                 alt="EMSync Logo"
                 height="50"
                 width="50">

            <h3>EMSync</h3>
        </div>

        <a href="../../Controller/LogoutController.php" class="logout-button">
            Log Out
        </a>
    </header>


    <nav class="page-nav">
        <div class="nav-item">
            <a href="Dashboard.php" class="active">Dashboard</a>
            <a href="Attendance.php">Attendance &amp; Leaves</a>
            <a href="Tasks.php">Task Board</a>
            <a href="Performance.php">Performance</a>
            <a href="HRRequests.php">HR Requests</a>
            <a href="Notices.php">Notices</a>
            <a href="Profile.php">My Profile</a>
        </div>
    </nav>


    <main>


        <div class="welcome">
            <div>
                <h1>
                    Welcome,
                    <?php echo htmlspecialchars($_SESSION["name"] ?? "Department Manager"); ?>
                </h1>

                <?php if (!empty($dept)) { ?>
                    <p>
                        <b>Department:</b>
                        <?php echo htmlspecialchars($dept); ?>
                    </p>
                <?php } ?>

                <p><b>Role:</b> Department Manager</p>
            </div>
        </div>

        <div class="overview">
            <div class="info-rows">

                <div class="counting-card">
                    <h3>Team Attendance</h3>

                    <h2>
                        <?php echo (int)$presentCount; ?>
                        /
                        <?php echo (int)$totalEmployees; ?>
                    </h2>

                    <a href="Attendance.php">View Attendance</a>
                </div>


                <div class="counting-card">
                    <h3>Admin Task Alerts</h3>

                    <h2>
                        <?php echo (int)$ongoingTasks; ?> Ongoing
                    </h2>

                    <a href="Tasks.php">Assign Tasks</a>
                </div>


                <div class="counting-card">
                    <h3>Pending Leaves</h3>

                    <h2>
                        <?php echo (int)$pendingLeaves; ?> Requests
                    </h2>

                    <a href="Attendance.php">Review Leaves</a>
                </div>


                <div class="counting-card">
                    <h3>Notice Alert</h3>

                    <h2>
                        <?php echo (int)$unreadNotices; ?> New
                    </h2>

                    <a href="Notices.php">View Notices</a>
                </div>

            </div>
        </div>


        <div class="card-section">

            <div class="section-title">
                <h2>Notice Board</h2>
                <a href="Notices.php">View All</a>
            </div>

            <table>
                <thead>
                    <tr>
                        <th>Category</th>
                        <th>Notice Details</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if (!empty($noticeList)) { ?>

                        <?php foreach ($noticeList as $notice) { ?>
                            <tr>
                                <td>
                                    <b>
                                        <?php echo htmlspecialchars($notice["category"]); ?>
                                    </b>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($notice["message"]); ?>
                                </td>
                            </tr>
                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="2" class="empty-msg">
                                No notices available right now.
                            </td>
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