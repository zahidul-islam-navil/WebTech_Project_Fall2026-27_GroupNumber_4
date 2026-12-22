<?php
include "../../Controller/NoticesController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Notices - Department Manager</title>

    <link rel="stylesheet" href="../Design/Profile.css">
</head>

<body class="team-lead">

    <div class="container">

        <div class="header">
            <img src="../img/ems-logo.jpg" alt="EMS Logo" id="logo">
            <h1>EMSync (Employee Management System)</h1>
        </div>


        <div class="topnav">
            <a href="Dashboard.php">Dashboard</a>
            <a href="Tasks.php">Task Board</a>
            <a href="HRRequests.php">HR Requests</a>
            <a href="Notices.php" class="active">Notices</a>
            <a href="Profile.php">My Profile</a>

            <a href="../../Controller/LogoutController.php"
               style="float: right;">
                Log Out
            </a>
        </div>

        <br>


        <div class="dashboard-section">

            <fieldset id="notice-pan">
                <legend>Notices &amp; Department Reports</legend>

                <table border="1" id="notice-all">

                    <tr>
                        <th>Date</th>
                        <th>Subject</th>
                        <th>Publisher</th>
                        <th>Document</th>
                    </tr>

                    <?php if (!empty($noticeList)) { ?>

                        <?php foreach ($noticeList as $notice) { ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($notice["notice_date"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($notice["subject"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($notice["publisher"]); ?>
                                </td>

                                <td>
                                    <?php
                                    echo htmlspecialchars(
                                        $notice["document"] ?? "No document"
                                    );
                                    ?>
                                </td>
                            </tr>

                        <?php } ?>

                    <?php } else { ?>

                        <tr>
                            <td colspan="4">
                                No notices available right now.
                            </td>
                        </tr>

                    <?php } ?>

                </table>
            </fieldset>

        </div>

    </div>


    <div class="footer">
        <h5>Created By MD Afsan Abid</h5>
    </div>

</body>
</html>