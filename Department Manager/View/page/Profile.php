<?php
include "../../Controller/ProfileController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>My Profile - Department Manager</title>

    <link rel="stylesheet" href="../design/Profile.css">
    <script src="../../Controller/dashboard.js" defer></script>
</head>

<body class="team-lead">

    <div class="container">

        <div class="header">
            <img src="../img/ems-logo.jpg" alt="EMS Logo" id="logo">
            <h1>EMSync (Employee Management System)</h1>
        </div>


        <div class="topnav">
            <a href="Dashboard.php">Dashboard</a>
            <a href="Attendance.php">Attendance & Leaves</a>
            <a href="Tasks.php">Task Board</a>
            <a href="Performance.php">Performance</a>
            <a href="HRRequests.php">HR Requests</a>
            <a href="Notices.php">Notices</a>
            <a href="Profile.php" class="active">My Profile</a>
            <a href="../../Controller/LogoutController.php" style="float: right;">
                Log Out
            </a>
        </div>

        <br>


        <!-- Profile Details -->
        <div class="dashboard-section">
            <fieldset id="profile">
                <legend>My Profile</legend>

                <table id="info">

                    <tr>
                        <td>Full Name:</td>
                        <td><?php echo htmlspecialchars($name ?? ""); ?></td>

                        <td>Username:</td>
                        <td><?php echo htmlspecialchars($username ?? ""); ?></td>
                    </tr>

                    <tr>
                        <td>Role / Actor:</td>
                        <td>Department Manager</td>

                        <td>Department Manager ID:</td>
                        <td><?php echo htmlspecialchars((string)($userId ?? "")); ?></td>
                    </tr>

                    <tr>
                        <td>Email:</td>
                        <td><?php echo htmlspecialchars($email ?? ""); ?></td>

                        <td>Phone Number:</td>
                        <td><?php echo htmlspecialchars($phone ?? ""); ?></td>
                    </tr>

                    <tr>
                        <td>Gender:</td>
                        <td><?php echo htmlspecialchars($gender ?? ""); ?></td>

                        <td>Current Department:</td>
                        <td>
                            <span id="currentDeptDisplay">
                                <?php echo htmlspecialchars($dept ?? ""); ?>
                            </span>
                        </td>
                    </tr>

                </table>
            </fieldset>
        </div>


        <!-- Change Department -->
        <div class="dashboard-section">

            <form method="post" action=""
                  onsubmit="return validateChangeDeptForm()">

                <fieldset id="cng-dept">
                    <legend>Change Department</legend>

                    <table id="dept">
                        <tr>
                            <td>
                                <label for="newDept">Select New Department:</label>
                            </td>

                            <td>
                                <select id="newDept" name="newDept">
                                    <option value="">Select Department</option>
                                    <option value="Software Engineering">
                                        Software Engineering
                                    </option>
                                    <option value="DevOps">
                                        DevOps
                                    </option>
                                    <option value="Software Quality Assurance">
                                        Software Quality Assurance
                                    </option>
                                    <option value="Cybersecurity">
                                        Cybersecurity
                                    </option>
                                </select>

                                <p class="error" id="NewDeptError">
                                    <?php echo htmlspecialchars($NewDeptError ?? ""); ?>
                                </p>
                            </td>
                        </tr>
                    </table>

                    <br>

                    <input type="submit"
                           name="changeDept"
                           value="Update Department">

                    <p>
                        <?php echo htmlspecialchars($DeptMessage ?? ""); ?>
                    </p>
                </fieldset>
            </form>
        </div>


        <!-- Change Password -->
        <div class="dashboard-section">

            <form method="post" action=""
                  onsubmit="return validateChangePasswordForm()">

                <fieldset id="pass">
                    <legend>Change Password</legend>

                    <table>
                        <tr>
                            <td>
                                <label for="currPassword">Current Password:</label>
                            </td>

                            <td>
                                <input type="password"
                                       id="currPassword"
                                       name="currPassword"
                                       placeholder="Enter current password">

                                <p class="error" id="CurrPasswordError">
                                    <?php echo htmlspecialchars($CurrPasswordError ?? ""); ?>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="newPassword">New Password:</label>
                            </td>

                            <td>
                                <input type="password"
                                       id="newPassword"
                                       name="newPassword"
                                       placeholder="Enter new password">

                                <p class="error" id="NewPasswordError">
                                    <?php echo htmlspecialchars($NewPasswordError ?? ""); ?>
                                </p>
                            </td>
                        </tr>

                        <tr>
                            <td>
                                <label for="confirmNewPassword">
                                    Confirm New Password:
                                </label>
                            </td>

                            <td>
                                <input type="password"
                                       id="confirmNewPassword"
                                       name="confirmNewPassword"
                                       placeholder="Re-enter new password">

                                <p class="error" id="ConfirmNewPasswordError">
                                    <?php echo htmlspecialchars($ConfirmNewPasswordError ?? ""); ?>
                                </p>
                            </td>
                        </tr>
                    </table>

                    <br>

                    <input type="submit"
                           name="changePassword"
                           value="Change Password">

                    <p>
                        <?php echo htmlspecialchars($PasswordMessage ?? ""); ?>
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