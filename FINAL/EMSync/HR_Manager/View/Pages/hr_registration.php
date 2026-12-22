<?php
include __DIR__ . "/../../Controller/HR/RegistrationController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Human Resource Registration</title>

    <link rel="stylesheet" href="../Design/hr_css/hr_portal.css">
    <link rel="stylesheet" href="../Design/hr_css/hr_main.css">
    <script src="../JS/hr_js/hr_portal.js" defer></script>
</head>

<body>

    <header class="pagehead">
        <div class="logo">
            <img src="../Images/ems-logo.jpg" alt="EMSync Logo">
            <h3>EMSync</h3>
        </div>
    </header>

    <nav class="page_nav">
        <div class="nav_item">
            <a href="../../../index.php">Home</a>
            <a href="hr_login.php">Login</a>
            <a href="hr_registration.php" class="active">Registration</a>
        </div>
    </nav>

    <main class="registration_main">
        <h2>HR Manager Registration</h2>

        <form method="post" action="" onsubmit="return validateregistration()" onreset="clearregerror()" novalidate>

            <div class="field">
                <label for="regName">Full Name</label>

                <input type="text" id="regName" name="regName"
                       placeholder="Enter full name"
                       value="<?php echo htmlspecialchars($Name); ?>">

                <span id="regnameerr" class="err_msg">
                    <?php echo $NameError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regId">HR Manager ID</label>

                <input type="text" id="regId" name="regId"
                     placeholder="HR-1001"
                      value="<?php echo htmlspecialchars($EmployeeID); ?>"
                      onkeyup="checkUser()">

                <span id="regiderr" class="err_msg">
                    <?php echo $EmployeeIDError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regEmail">E-mail</label>

                <input type="email" id="regEmail" name="regEmail"
                       placeholder="Enter e-mail"
                       value="<?php echo htmlspecialchars($Email); ?>">

                <span id="regmailerr" class="err_msg">
                    <?php echo $EmailError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regPhone">Phone Number</label>

                <input type="tel" id="regPhone" name="regPhone"
                       placeholder="01XXXXXXXXX"
                       value="<?php echo htmlspecialchars($Phone); ?>">

                <span id="regfonerr" class="err_msg">
                    <?php echo $PhoneError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regEmergency">Emergency Contact</label>

                <input type="tel" id="regEmergency" name="regEmergency"
                       placeholder="01XXXXXXXXX"
                       value="<?php echo htmlspecialchars($EmergencyContact); ?>">

                <span id="regemererr" class="err_msg">
                    <?php echo $EmergencyContactError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regDepartment">Department</label>

                <select id="regDepartment" name="regDepartment">
                    <option value="">Select Department</option>

                    <option value="Software Engineering" <?php if($Department == "Software Engineering") echo "selected"; ?>>Software Engineering</option>

                    <option value="Human Resources" <?php if($Department == "Human Resources") echo "selected"; ?>>Human Resources</option>

                    <option value="Finance" <?php if($Department == "Finance") echo "selected"; ?>>Finance</option>

                    <option value="Marketing" <?php if($Department == "Marketing") echo "selected"; ?>>Marketing</option>

                    <option value="Administration" <?php if($Department == "Administration") echo "selected"; ?>>Administration</option>
                </select>

                <span id="regdepterr" class="err_msg">
                    <?php echo $DepartmentError; ?>
                </span>
            </div>

          

            <div class="field">
                <label for="regGender">Gender</label>

                <select id="regGender" name="regGender">
                    <option value="">Select Gender</option>

                    <option value="Male" <?php if($Gender == "Male") echo "selected"; ?>>Male</option>

                    <option value="Female" <?php if($Gender == "Female") echo "selected"; ?>>Female</option>

                    <option value="Other" <?php if($Gender == "Other") echo "selected"; ?>>Other</option>
                </select>

                <span id="reggenderr" class="err_msg">
                    <?php echo $GenderError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regDob">Date of Birth</label>

                <input type="date" id="regDob" name="regDob"
                       value="<?php echo htmlspecialchars($DateOfBirth); ?>">

                <span id="regdberr" class="err_msg">
                    <?php echo $DateOfBirthError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regBlood">Blood Group</label>

                <select id="regBlood" name="regBlood">
                    <option value="">Select Blood Group</option>

                    <option value="A+" <?php if($BloodGroup == "A+") echo "selected"; ?>>A+</option>

                    <option value="A-" <?php if($BloodGroup == "A-") echo "selected"; ?>>A-</option>

                    <option value="B+" <?php if($BloodGroup == "B+") echo "selected"; ?>>B+</option>

                    <option value="B-" <?php if($BloodGroup == "B-") echo "selected"; ?>>B-</option>

                    <option value="AB+" <?php if($BloodGroup == "AB+") echo "selected"; ?>>AB+</option>

                    <option value="AB-" <?php if($BloodGroup == "AB-") echo "selected"; ?>>AB-</option>

                    <option value="O+" <?php if($BloodGroup == "O+") echo "selected"; ?>>O+</option>

                    <option value="O-" <?php if($BloodGroup == "O-") echo "selected"; ?>>O-</option>
                </select>

                <span id="regblderr" class="err_msg">
                    <?php echo $BloodGroupError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regAddress">Address</label>

                <textarea id="regAddress" name="regAddress" placeholder="Enter address" rows="3"><?php echo htmlspecialchars($Address); ?></textarea>

                <span id="regadderr" class="err_msg">
                    <?php echo $AddressError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regpassword">Password</label>

                <input type="password" id="regpassword"
                       name="regpassword" placeholder="At least 8 characters">

                <span id="regpasserr" class="err_msg">
                    <?php echo $PasswordError; ?>
                </span>
            </div>

            <div class="field">
                <label for="regConfirm">Confirm Password</label>

                <input type="password" id="regConfirm"
                       name="regConfirm" placeholder="Confirm password">

                <span id="confirmerr" class="err_msg">
                    <?php echo $ConfirmPasswordError; ?>
                </span>
            </div>

            <div class="checkbox_field">

                <input type="checkbox" id="regTerms" name="regTerms"
                       value="yes" <?php if($Terms == "yes") echo "checked"; ?>>

                <label for="regTerms">I agree to all Terms and Services</label>

                <span id="regtermerr" class="err_msg">
                    <?php echo $TermsError; ?>
                </span>

            </div>

            <div class="form_btn">
                <button type="submit">Register</button>
                <button type="reset" class="reset-button">Reset</button>
            </div>

        </form>

        <p class="err_msg">
            <?php echo htmlspecialchars($RegistrationMessage); ?>
        </p>

        <p class="bottom-link">
            Already have an account?
            <a href="hr_login.php">Login</a>
        </p>

    </main>

    <footer>EMSync &copy; 2026</footer>

</body>
</html>