<?php
include "../../Controller/HRRequestsController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>HR Requests - Department Manager</title>

    <link rel="stylesheet" href="../design/Profile.css">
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
            <a href="HRRequests.php" class="active">HR Requests</a>
            <a href="Notices.php">Notices</a>
            <a href="Profile.php">My Profile</a>

            <a href="../../Controller/LogoutController.php"
               style="float: right;">
                Log Out
            </a>
        </div>

        <br>


        <div class="dashboard-section">

            <form method="post" action="">

                <input type="hidden"
                       name="csrf_token"
                       value="<?php echo htmlspecialchars($_SESSION["hr_token"]); ?>">

                <fieldset id="hr-requests">

                    <legend>HR Requests (New Hires &amp; Transfers)</legend>

                    <table>

                        <tr>
                            <td>
                                <label for="requestType">Request Type:</label>
                            </td>

                            <td>
                                <select id="requestType" name="requestType">

                                    <option value="">Select request category</option>

                                    <option value="hire"
                                        <?php if ($requestType == "hire") echo "selected"; ?>>
                                        Request New Hire
                                    </option>

                                    <option value="transfer"
                                        <?php if ($requestType == "transfer") echo "selected"; ?>>
                                        Request Internal Transfer
                                    </option>

                                </select>

                                <p class="error" id="ReqTypeError">
                                    <?php echo htmlspecialchars($ReqTypeError); ?>
                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <label for="reqRole">Designation / Role:</label>
                            </td>

                            <td>
                                <input type="text"
                                       id="reqRole"
                                       name="reqRole"
                                       maxlength="100"
                                       placeholder="e.g., Backend Python Engineer"
                                       value="<?php echo htmlspecialchars($reqRole); ?>">

                                <p class="error" id="ReqRoleError">
                                    <?php echo htmlspecialchars($ReqRoleError); ?>
                                </p>
                            </td>
                        </tr>


                        <tr>
                            <td>
                                <label for="reqReason">Role Description:</label>
                            </td>

                            <td>
                                <textarea
                                    id="reqReason"
                                    name="reqReason"
                                    rows="4"
                                    placeholder="Explain team workload or skill gap"><?php echo htmlspecialchars($reqReason); ?></textarea>

                                <p class="error" id="ReqReasonError">
                                    <?php echo htmlspecialchars($ReqReasonError); ?>
                                </p>
                            </td>
                        </tr>

                    </table>

                    <br>

                    <input type="submit"
                           name="submitRequest"
                           value="Submit Request to HR">

                    <p>
                        <?php echo htmlspecialchars($Message); ?>
                    </p>

                </fieldset>

            </form>

        </div>

    </div>


    <div class="footer">
        <h5>Created By MD Afsan Abid</h5>
    </div>

</body>
</html>