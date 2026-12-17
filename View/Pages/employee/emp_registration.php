<?php
include "../../../Controller/employee/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration</title>
    <link rel="stylesheet" href="../../Design/employee/emp_portal.css">
    <script src="../../JS/employee/emp_portal.js" defer></script>
</head>
<body>

    <header class="page-header">
        <div class="logo">
            <img src="../../Images/ems-logo.jpg" alt="EMSync Logo" height="50" width="50">
            <h3>EMSync</h3>
        </div>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="../../../index.html">Home</a>
            <a href="emp_login.php">Login</a>
            <a href="emp_registration.php" class="active">Registration</a>
        </div>
    </nav>

    <main class="registration-main">
        <h2>Employee Registration</h2>

        <form method="post" action="" enctype="multipart/form-data" onreset="clearRegistrationErrors()" novalidate>

        <fieldset>
            <legend>Employee Information</legend>

                <div class="field">
                    <label for="regName">Full Name</label>
                    <input type="text" id="regName" name="regName" placeholder="Enter full name" value="<?php echo htmlspecialchars($Name); ?>">
                    <p id="regNameError" class="error-message"><?php echo $NameError; ?></p>
                </div>

                <div class="field">
                    <label for="regId">Employee ID</label>
                    <input type="text" id="regId" name="regId" placeholder="Enter ID" value="<?php echo htmlspecialchars($EmployeeId); ?>">
                    <p id="regIdError" class="error-message"><?php echo $EmployeeIdError; ?></p>
                </div>

                <div class="field">
                    <label for="regEmail">Email</label>
                    <input type="email" id="regEmail" name="regEmail" placeholder="Enter email" value="<?php echo htmlspecialchars($Email); ?>">
                    <p id="regEmailError" class="error-message"><?php echo $EmailError; ?></p>
                </div>

                <div class="field">
                    <label for="regPhone">Phone Number</label>
                    <input type="tel" id="regPhone" name="regPhone" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Phone); ?>">
                    <p id="regPhoneError" class="error-message"><?php echo $PhoneError; ?></p>
                </div>

                <div class="field">
                    <label for="regEmergency">Emergency Contact</label>
                    <input type="tel" id="regEmergency" name="regEmergency" placeholder="01XXXXXXXXX" value="<?php echo htmlspecialchars($Emergency); ?>">
                    <p id="regEmergencyError" class="error-message"><?php echo $EmergencyError; ?></p>
                </div>

        </fieldset>

        <fieldset>
            <legend>Job Information</legend>

                <div class="field">
                    <label for="regDepartment">Department</label>
                    <select id="regDepartment" name="regDepartment">
                        <option value="">Select department</option>
                        <option <?php if($Department == "Software Engineering") echo "selected"; ?>>Software Engineering</option>
                        <option <?php if($Department == "Human Resources") echo "selected"; ?>>Human Resources</option>
                        <option <?php if($Department == "Finance") echo "selected"; ?>>Finance</option>
                        <option <?php if($Department == "Marketing") echo "selected"; ?>>Marketing</option>
                        <option <?php if($Department == "Administration") echo "selected"; ?>>Administration</option>
                    </select>
                    <p id="regDepartmentError" class="error-message"><?php echo $DepartmentError; ?></p>
                </div>

                <div class="field">
                    <label for="regPosition">Position</label>
                    <select id="regPosition" name="regPosition">
                        <option value="">Select position</option>
                        <option <?php if($Position == "Frontend Developer") echo "selected"; ?>>Frontend Developer</option>
                        <option <?php if($Position == "Backend Developer") echo "selected"; ?>>Backend Developer</option>
                        <option <?php if($Position == "HR Officer") echo "selected"; ?>>HR Officer</option>
                        <option <?php if($Position == "Accountant") echo "selected"; ?>>Accountant</option>
                        <option <?php if($Position == "Marketing Executive") echo "selected"; ?>>Marketing Executive</option>
                        <option <?php if($Position == "Office Assistant") echo "selected"; ?>>Office Assistant</option>
                    </select>
                    <p id="regPositionError" class="error-message"><?php echo $PositionError; ?></p>
                </div>

        </fieldset>

        <fieldset>
            <legend>Personal Details</legend>

                <div class="field">
                    <label>Gender</label>
                    <div class="gender-options">
                        <label>
                            <input type="radio" id="regMale" name="regGender" value="Male" <?php if($Gender == "Male") echo "checked"; ?>> Male
                        </label>
                        <label>
                            <input type="radio" id="regFemale" name="regGender" value="Female" <?php if($Gender == "Female") echo "checked"; ?>> Female
                        </label>
                    </div>
                    <p id="regGenderError" class="error-message"><?php echo $GenderError; ?></p>
                </div>

                <div class="field">
                    <label for="regDob">Date of Birth</label>
                    <input type="date" id="regDob" name="regDob" value="<?php echo htmlspecialchars($Dob); ?>">
                    <p id="regDobError" class="error-message"><?php echo $DobError; ?></p>
                </div>

                <div class="field">
                    <label for="regBlood">Blood Group</label>
                    <select id="regBlood" name="regBlood">
                        <option value="">Select blood group</option>
                        <option <?php if($Blood == "A+") echo "selected"; ?>>A+</option>
                        <option <?php if($Blood == "A-") echo "selected"; ?>>A-</option>
                        <option <?php if($Blood == "B+") echo "selected"; ?>>B+</option>
                        <option <?php if($Blood == "B-") echo "selected"; ?>>B-</option>
                        <option <?php if($Blood == "AB+") echo "selected"; ?>>AB+</option>
                        <option <?php if($Blood == "AB-") echo "selected"; ?>>AB-</option>
                        <option <?php if($Blood == "O+") echo "selected"; ?>>O+</option>
                        <option <?php if($Blood == "O-") echo "selected"; ?>>O-</option>
                    </select>
                    <p id="regBloodError" class="error-message"><?php echo $BloodError; ?></p>
                </div>

                <div class="field">
                    <label for="regAddress">Address</label>
                    <textarea id="regAddress" name="regAddress" rows="3" placeholder="Enter address"><?php echo htmlspecialchars($Address); ?></textarea>
                    <p id="regAddressError" class="error-message"><?php echo $AddressError; ?></p>
                </div>

                <div class="field">
                    <label for="regImage">Profile Image</label>
                    <input type="file" id="regImage" name="regImage" accept="image/*">
                    <p id="regImageError" class="error-message"><?php echo $ImageError; ?></p>
                </div>

        </fieldset>

        <fieldset>
            <legend>Account Security</legend>

                <div class="field">
                    <label for="regPassword">Password</label>
                    <input type="password" id="regPassword" name="regPassword" placeholder="At least 8 characters">
                    <p id="regPasswordError" class="error-message"><?php echo $PasswordError; ?></p>
                </div>

                <div class="field">
                    <label for="regConfirm">Confirm Password</label>
                    <input type="password" id="regConfirm" name="regConfirm" placeholder="Confirm password">
                    <p id="regConfirmError" class="error-message"><?php echo $ConfirmPasswordError; ?></p>
                </div>

        </fieldset>

            <div class="checkbox-field">
                <input type="checkbox" id="regTerms" name="regTerms" value="yes" <?php if($Terms == "yes") echo "checked"; ?>>
                <label for="regTerms">I agree to all Terms and Services</label>
            </div>
            <p id="regTermsError" class="error-message"><?php echo $TermsError; ?></p>

            <p id="registrationMessage" class="form-error"><?php echo $RegistrationMessage; ?></p>

            <div class="form-buttons">
                <button type="submit">Registration</button>
                <button type="reset" class="reset-button">Reset</button>
            </div>

        </form>

        <p class="bottom-link">Already have an account? <a href="emp_login.php">Login</a></p>
    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>
