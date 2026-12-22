<?php
require_once "../../Controller/AdminProfileController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - My Profile &amp; Security</title>
    <link rel="stylesheet" href="../Design/admin.css">
</head>
<body>
    <div class="admin-shell">
        <div class="admin-sidebar">
            <div class="sidebar-header">
                <img src="../Images/ems-logo.jpg" alt="EMSync" class="sidebar-logo">
                <div class="sidebar-title"><h2>EMSync</h2></div>
            </div>

            <div class="sidebar-menu">
                <a href="AdminDashboard.php">Dashboard</a>
                <a href="AdminEmployeeDirectory.php">Employee Directory</a>
                <a href="AdminTasks.php">Task Assignments</a>
                <a href="AdminNotices.php">Notice Management</a>
                <a href="AdminProfile.php" class="active">My Profile &amp; Security</a>
            </div>

            <div class="sidebar-footer">EMSync &copy; 2026</div>
        </div>

        <div class="admin-main">
            <div class="admin-topbar">
                <div class="topbar-user">
                    <img src="../Images/admin.png" alt="Admin">
                    <strong><?php echo adminEscape($Admin["FullName"]); ?> (Admin)</strong>
                </div>
                <div class="topbar-actions">
                    <form method="post" action="../../Controller/AdminLogoutController.php">
                        <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                        <input type="submit" value="Sign Out" class="logout-btn">
                    </form>
                </div>
            </div>

            <div class="page-content">
                <div class="page-header"><h1>My Profile &amp; Security</h1></div>

                <?php if($Message != "") { ?>
                    <p role="status"><?php echo adminEscape($Message); ?></p>
                <?php } ?>


                <form method="post" action="AdminProfile.php">
                    <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                    <input type="hidden" name="action" value="profile">
                    <fieldset>
                        <legend>Administrator Profile</legend>
                        <table class="form-table">
                            <tr><td>Admin ID:</td><td><?php echo (int)$Admin["AdminID"]; ?></td></tr>
                            <tr><td>Username:</td><td><?php echo adminEscape($Admin["UserName"]); ?></td></tr>
                            <tr><td>NID Number:</td><td><?php echo adminEscape($Admin["NidNumber"]); ?></td></tr>
                            <tr>
                                <td><label for="FullName">Full Name:</label></td>
                                <td>
                                    <input type="text" name="FullName" id="FullName" value="<?php echo adminEscape($FullName); ?>">
                                    <span class="nameError"><?php echo adminEscape($FullNameError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="DOB">Date of Birth:</label></td>
                                <td>
                                    <input type="date" name="DOB" id="DOB" value="<?php echo adminEscape($DOB); ?>">
                                    <span class="dobError"><?php echo adminEscape($DOBError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td>Gender:</td>
                                <td>
                                    <label class="choice"><input type="radio" name="gender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male</label>
                                    <label class="choice"><input type="radio" name="gender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female</label>
                                    <span class="genderError"><?php echo adminEscape($GenderError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="WorkEmail">Work Email:</label></td>
                                <td>
                                    <input type="email" name="WorkEmail" id="WorkEmail" value="<?php echo adminEscape($WorkEmail); ?>">
                                    <span class="emailError"><?php echo adminEscape($WorkEmailError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="MobileNumber">Mobile Number:</label></td>
                                <td>
                                    <input type="tel" name="MobileNumber" id="MobileNumber" value="<?php echo adminEscape($MobileNumber); ?>">
                                    <span class="phoneError"><?php echo adminEscape($MobileNumberError); ?></span>
                                </td>
                            </tr>
                        </table>
                        <div class="form-buttons"><input type="submit" value="Update Profile"></div>
                    </fieldset>
                </form>

                <form method="post" action="AdminProfile.php">
                    <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                    <input type="hidden" name="action" value="password">
                    <fieldset>
                        <legend>Change Password</legend>
                        <table class="form-table">
                            <tr>
                                <td><label for="CurrentPassword">Current Password:</label></td>
                                <td>
                                    <input type="password" name="CurrentPassword" id="CurrentPassword" autocomplete="current-password">
                                    <span class="passwordError"><?php echo adminEscape($CurrentPasswordError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="Password">New Password:</label></td>
                                <td>
                                    <input type="password" name="Password" id="Password" autocomplete="new-password">
                                    <p class="hint">At least 8 characters, 1 uppercase letter, 1 number and 1 special character (_, @, &amp;, $).</p>
                                    <span class="passwordError"><?php echo adminEscape($PasswordError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="ConfirmPassword">Confirm New Password:</label></td>
                                <td>
                                    <input type="password" name="ConfirmPassword" id="ConfirmPassword" autocomplete="new-password">
                                    <span class="confirmError"><?php echo adminEscape($ConfirmPasswordError); ?></span>
                                </td>
                            </tr>
                        </table>
                        <div class="form-buttons"><input type="submit" value="Change Password"></div>
                    </fieldset>
                </form>

                <form method="post" action="AdminProfile.php">
                    <input type="hidden" name="csrf_token" value="<?php echo adminEscape($AdminToken); ?>">
                    <input type="hidden" name="action" value="recovery">
                    <fieldset>
                        <legend>Recovery Information</legend>
                        <table class="form-table">
                            <tr>
                                <td><label for="RecoveryPassword">Current Password:</label></td>
                                <td>
                                    <input type="password" name="RecoveryPassword" id="RecoveryPassword" autocomplete="current-password">
                                    <span class="passwordError"><?php echo adminEscape($RecoveryPasswordError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="SecurityQuestion">Recovery Question:</label></td>
                                <td>
                                    <select name="SecurityQuestion" id="SecurityQuestion">
                                        <option value="">Select a Question</option>
                                        <?php foreach($Questions as $Question) { ?>
                                            <option value="<?php echo adminEscape($Question); ?>" <?php if($SecurityQuestion == $Question) echo "selected"; ?>><?php echo adminEscape($Question); ?></option>
                                        <?php } ?>
                                    </select>
                                    <span class="securityQError"><?php echo adminEscape($SecurityQuestionError); ?></span>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="SecurityAnswer">New Recovery Answer:</label></td>
                                <td>
                                    <input type="text" name="SecurityAnswer" id="SecurityAnswer">
                                    <span class="securityAnsError"><?php echo adminEscape($SecurityAnswerError); ?></span>
                                </td>
                            </tr>
                        </table>
                        <div class="form-buttons"><input type="submit" value="Update Recovery Information"></div>
                    </fieldset>
                </form>

            </div>
        </div>
    </div>
</body>
</html>
