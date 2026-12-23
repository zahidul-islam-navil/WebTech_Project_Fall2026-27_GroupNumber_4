<?php
include __DIR__ . "/../../Controller/HR/NoticeController.php";
?>

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Notice Management - EMSync</title>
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
                <a href="hr_notice.php" class="active">Notices</a>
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
                <h2>Notice Management</h2>

                <form method="post" action="">
                    <input type="hidden" name="notice_token"
                     value="<?php echo htmlspecialchars($_SESSION["notice_token"]); ?>">

                    <div class="field">
                        <label for="noticeTitle">Notice Title</label>
                        <input type="text" id="noticeTitle" name="noticeTitle" placeholder="Enter notice title" value="<?php echo htmlspecialchars($Title); ?>">
                        <span class="error">
                            <?php echo $TitleError; ?>
                        </span>
                    </div>

                    <div class="field">
                        <label for="noticeDescription">Notice Description</label>
                        <textarea id="noticeDescription" name="noticeDescription" placeholder="Enter notice description" rows="3"><?php echo htmlspecialchars($Description); ?></textarea>
                        <span class="error">
                            <?php echo $DescriptionError; ?>
                        </span>
                    </div>
                    <div class="form_btn">
                        <button type="submit">Publish Notice</button>
                        <button type="reset" class="reset-button">Reset</button>
                    </div>
                    <p class="success"><?php echo $Message; ?></p>
                </form>
                <div class="employee_form">
                    <h2>Published Notices</h2>
                    <div class="employee_table">

                        <table>
                            <thead>

                                <tr>
                                    <th>Notice Title</th>
                                    <th>Notice Description</th>
                                </tr>
                            </thead>
                            
                           <tbody>

                            <?php while($notice = $Notices->fetch_assoc()) { ?>

                                <tr>
                                    <td>
                                        <?php echo htmlspecialchars($notice["title"]); ?>
                                    </td>

                                    <td>
                                        <?php echo htmlspecialchars($notice["description"]); ?>
                                    </td>
                                </tr>

                            <?php } ?>

                            <?php if($Notices->num_rows == 0) { ?>

                                <tr>
                                    <td colspan="2">No notices published yet.</td>
                                </tr>

                            <?php } ?>

                        </tbody>
                        </table>
                    </div>
                </div>
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
