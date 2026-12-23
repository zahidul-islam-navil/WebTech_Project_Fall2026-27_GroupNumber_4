<?php
require_once __DIR__ . "/../../Controller/HR/RequestController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Requests - EMSync</title>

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
            <a href="hr_leave.php">Leave</a>
            <a href="hr_attendance.php">Attendance</a>
            <a href="hr_requests.php" class="active">Requests</a>
        </div>

        <div class="dashboard_logout">
            <a href="hr_logout.php">Logout</a>
        </div>

    </nav>

    <main class="employee_main">

        <fieldset class="employee_fieldset">

            <div class="employee_header">
                <h2>Hiring Requests</h2>
            </div>

            <p>
                <?php echo htmlspecialchars($Message); ?>
            </p>

            <span class="error">
                <?php echo htmlspecialchars($DecisionError); ?>
            </span>

            <div class="employee_table">

                <table>
                    <thead>
                        <tr>
                            <th>Department Manager</th>
                            <th>Department</th>
                            <th>Request Type</th>
                            <th>Designation</th>
                            <th>Description</th>
                            <th>Status</th>
                            <th>HR Response</th>
                        </tr>
                    </thead>

                    <tbody>

                        <?php foreach($Requests as $Request) { ?>

                            <tr>
                                <td>
                                    <?php echo htmlspecialchars($Request["manager_name"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($Request["department"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($Request["request_type"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($Request["designation"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($Request["description"]); ?>
                                </td>

                                <td>
                                    <?php echo htmlspecialchars($Request["status"]); ?>
                                </td>

                                <td>

                                    <?php if($Request["status"] == "Pending") { ?>

                                        <form method="post" action="hr_requests.php">

                                            <input type="hidden" name="hiring_token"
                                                   value="<?php echo htmlspecialchars($_SESSION["hiring_token"]); ?>">

                                            <input type="hidden" name="request_id"
                                                   value="<?php echo (int)$Request["request_id"]; ?>">

                                            <textarea name="response"
                                                      placeholder="Enter HR response"></textarea>

                                            <select name="decision" required>
                                                <option value="">Select Decision</option>
                                                <option value="Approved">Approve</option>
                                                <option value="Rejected">Reject</option>
                                            </select>

                                            <button type="submit">Update</button>

                                        </form>

                                    <?php } else { ?>

                                        <?php echo htmlspecialchars($Request["hr_response"] ?? "-"); ?>

                                    <?php } ?>

                                </td>
                            </tr>

                        <?php } ?>

                        <?php if(empty($Requests)) { ?>

                            <tr>
                                <td colspan="7">No hiring requests found.</td>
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