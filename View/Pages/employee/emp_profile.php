<?php
include "../../../Controller/employee/ProfileController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Profile</title>
    <link rel="stylesheet" href="../../Design/employee/emp_main.css">
    <script src="../../JS/employee/emp_main.js" defer></script>
</head>
<body>

    <header class="page-header">
        <div class="logo">
            <img src="../../Images/ems-logo.jpg" height="50" width="50">
            <h3>EMSync</h3>
        </div>
        <button type="button" id="logoutButton" class="logout-button">Logout</button>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="emp_dashboard.php">Dashboard</a>
            <a href="emp_attendance.php">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php">Tasks</a>
            <a href="emp_payslips.php">Payslips</a>
            <a href="emp_notices.php">Notices</a>
            <a href="emp_performance.php">Performance</a>
            <a href="emp_profile.php" class="active">My Profile</a>
        </div>
    </nav>

    <main>

        <div class="employee-information">
            <h2>My Information</h2>

            <div class="employee-image">
                <img src="../../Images/employee.png">
            </div>

            <div class="info-rows">
                <div>
                    <p>Name</p>
                    <p><b><?php echo htmlspecialchars($User["name"]); ?></b></p>
                </div>

                <div>
                    <p>Employee ID</p>
                    <p><b><?php echo htmlspecialchars($User["employee_id"]); ?></b></p>
                </div>

                <div>
                    <p>Department</p>
                    <p><b><?php echo htmlspecialchars($User["department"]); ?></b></p>
                </div>

                <div>
                    <p>Position</p>
                    <p><b><?php echo htmlspecialchars($User["position"]); ?></b></p>
                </div>

                <div>
                    <p>Gender</p>
                    <p><b><?php echo htmlspecialchars($User["gender"]); ?></b></p>
                </div>

                <div>
                    <p>Date of Birth</p>
                    <p><b><?php echo htmlspecialchars($User["dob"]); ?></b></p>
                </div>

                <div>
                    <p>Blood Group</p>
                    <p><b><?php echo htmlspecialchars($User["blood_group"]); ?></b></p>
                </div>
            </div>
        </div>

        <div>
            <h2>Update Contact Details</h2>
            <form method="POST" action="" novalidate>
                <input type="hidden" name="updateContact" value="yes">

                <div class="field">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" placeholder="Enter email" value="<?php echo htmlspecialchars($Email); ?>">
                    <p id="emailError" class="error-message"><?php echo $EmailError; ?></p>
                </div>

                <div class="field">
                    <label for="phone">Phone Number</label>
                    <input type="tel" id="phone" name="phone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="phoneError" class="error-message"><?php echo $PhoneError; ?></p>
                </div>

                <div class="field">
                    <label for="emergency">Emergency Contact</label>
                    <input type="tel" id="emergency" name="emergency" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Emergency); ?>">
                    <p id="emergencyError" class="error-message"><?php echo $EmergencyError; ?></p>
                </div>

                <div class="field">
                    <label for="address">Address</label>
                    <textarea id="address" name="address" rows="3" placeholder="Enter address"><?php echo htmlspecialchars($Address); ?></textarea>
                    <p id="addressError" class="error-message"><?php echo $AddressError; ?></p>
                </div>

                <p id="profileMessage"><?php echo $ProfileMessage; ?></p>

                <button type="submit">Save Changes</button>
            </form>
        </div>

        <div>
            <h2>Change Password</h2>

            <form id="passwordForm" method="POST" action="" novalidate>
                <input type="hidden" name="changePassword" value="yes">

                <div class="field">
                    <label for="currentPassword">Current Password</label>
                    <input type="password" id="currentPassword" name="currentPassword" placeholder="Enter current password">
                    <p id="currentPasswordError" class="error-message"><?php echo $CurrentPasswordError; ?></p>
                </div>

                <div class="field">
                    <label for="newPassword">New Password</label>
                    <input type="password" id="newPassword" name="newPassword" placeholder="Enter new password">
                    <p id="newPasswordError" class="error-message"><?php echo $NewPasswordError; ?></p>
                </div>

                <div class="field">
                    <label for="confirmPassword">Confirm New Password</label>
                    <input type="password" id="confirmPassword" name="confirmPassword" placeholder="Confirm new password">
                    <p id="confirmPasswordError" class="error-message"><?php echo $ConfirmPasswordError; ?></p>
                </div>

                <p id="passwordMessage"><?php echo $PasswordMessage; ?></p>
                <button type="submit">Change Password</button>
            </form>
        </div>

        <div class="contact-information">
            <h2>Contact Information</h2>

            <div class="info-rows">
                <div>
                    <p>Email</p>
                    <p><b id="shownEmail"><?php echo htmlspecialchars($User["email"]); ?></b></p>
                </div>

                <div>
                    <p>Phone Number</p>
                    <p><b id="shownPhone"><?php echo htmlspecialchars($User["phone"]); ?></b></p>
                </div>

                <div>
                    <p>Emergency Contact</p>
                    <p><b id="shownEmergency"><?php echo htmlspecialchars($User["emergency_contact"]); ?></b></p>
                </div>

                <div>
                    <p>Address</p>
                    <p><b id="shownAddress"><?php echo htmlspecialchars($User["address"]); ?></b></p>
                </div>
            </div>
        </div>
        <div class="delete-account">
            <form method="POST" action="" onsubmit="return confirm('Are you sure you want to delete your account permanently?')">
        
                <input type="hidden" name="deleteAccount" value="yes">
        
                <button type="submit" class="delete-button">Delete Account</button>
        
                <p class="error-message"><?php echo $DeleteMessage; ?></p>
        
            </form>
        </div>
    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>