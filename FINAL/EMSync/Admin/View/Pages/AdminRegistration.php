<?php
require_once "../../Controller/AdminRegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Admin Registration</title>
    <link rel="stylesheet" href="../Design/admin.css">
</head>

<body class="auth-body">
    <div class="auth-container">

        <div class="auth-header">
            <img src="../Images/ems-logo.jpg">
            <h1>Admin Registration Form</h1>
            <p>Employee Management System</p>
        </div>

        <form id="adminRegisterForm" method="post" action="" onreset="clearUniqueErrors()">

            <fieldset>
                <legend>Personal Information</legend>

                <table class="form-table">

                    <tr>
                        <td><label for="FullName">Full Name: </label></td>
                        <td>
                            <input type="text" id="FullName" name="FullName"
                                   placeholder="e.g. Md. Zahidul Islam Navil"
                                   value="<?php echo htmlspecialchars($FullName); ?>">

                            <span class="nameError">
                                <?php echo htmlspecialchars($FullNameError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="Username">Username: </label></td>
                        <td>
                            <input type="text" id="Username" name="UserName" oninput="checkUnique('UserName', 'Username', 'UserError')"
                                   placeholder="e.g. pengvil"
                                   value="<?php echo htmlspecialchars($UserName); ?>">

                            <span class="userError" id="UserError" aria-live="polite">
                                <?php echo htmlspecialchars($UserNameError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="DOB">Date of Birth: </label></td>
                        <td>
                            <input type="date" id="DOB" name="DOB"
                                   value="<?php echo htmlspecialchars($DOB); ?>">

                            <span class="dobError">
                                <?php echo htmlspecialchars($DOBError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label>Gender: </label></td>
                        <td>
                            <label class="choice">
                                <input type="radio" name="gender" value="Male"
                                    <?php if ($Gender == "Male") echo "checked"; ?>>
                                Male
                            </label>

                            <label class="choice">
                                <input type="radio" name="gender" value="Female"
                                    <?php if ($Gender == "Female") echo "checked"; ?>>
                                Female
                            </label>

                            <span class="genderError">
                                <?php echo htmlspecialchars($GenderError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="NidNumber">NID Number: </label></td>
                        <td>
                            <input type="text" id="NidNumber" name="NidNumber" oninput="checkUnique('NidNumber', 'NidNumber', 'NidError')"
                                   placeholder="e.g. 1234567890"
                                   value="<?php echo htmlspecialchars($NidNumber); ?>">

                            <span class="nidError" id="NidError" aria-live="polite">
                                <?php echo htmlspecialchars($NidNumberError); ?>
                            </span>
                        </td>
                    </tr>


                </table>
            </fieldset>


            <fieldset>
                <legend>Admin Information</legend>

                <table class="form-table">

                    <tr>
                        <td><label for="AdminID">Admin ID: </label></td>
                        <td>
                            <input type="text" id="AdminID" name="AdminID"
                                   value="<?php echo htmlspecialchars($AdminID); ?>"
                                   readonly
                                   style="background-color: #eef2f7; font-weight: bold;">

                            <span class="idError" id="AdminIDError">
                                <?php echo htmlspecialchars($AdminIDError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="WorkEmail">Work Email: </label></td>
                        <td>
                            <input type="email" id="WorkEmail" name="WorkEmail" oninput="checkUnique('WorkEmail', 'WorkEmail', 'EmailError')"
                                   placeholder="e.g. xyz@emsync.corp"
                                   value="<?php echo htmlspecialchars($WorkEmail); ?>">

                            <span class="emailError" id="EmailError" aria-live="polite">
                                <?php echo htmlspecialchars($WorkEmailError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="MobileNumber">Mobile Number: </label></td>
                        <td>
                            <input type="tel" id="MobileNumber" name="MobileNumber"
                                   placeholder="e.g. 01XXXXXXXXX"
                                   value="<?php echo htmlspecialchars($MobileNumber); ?>">

                            <span class="phoneError" id="PhoneError">
                                <?php echo htmlspecialchars($MobileNumberError); ?>
                            </span>
                        </td>
                    </tr>

                </table>
            </fieldset>


            <fieldset>
                <legend>Security Information</legend>

                <table class="form-table">

                    <tr>
                        <td><label for="Password">Password: </label></td>
                        <td>
                            <input type="password" id="Password" name="Password"
                                   placeholder="e.g. Admin@123">

                            <p class="hint">
                                Must be at least 8 characters, contain at least
                                1 uppercase letter, 1 number, and 1 special
                                character (_, @, &, $)
                            </p>

                            <span class="passwordError" id="PasswordError">
                                <?php echo htmlspecialchars($PasswordError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="ConfirmPassword">Confirm Password: </label></td>
                        <td>
                            <input type="password" id="ConfirmPassword"
                                   name="ConfirmPassword"
                                   placeholder="e.g. Admin@123">

                            <span class="confirmError" id="ConfirmError">
                                <?php echo htmlspecialchars($ConfirmPasswordError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="SecretCode">Secret Code: </label></td>
                        <td>
                            <input type="password" id="SecretCode" name="SecretCode" oninput="checkPrivateFields()">
                            <?php if(!isLocalRegistration()) { ?>
                                <p class="hint">Enter the registration secret code to check NID and work email availability.</p>
                            <?php } ?>

                            <span class="secretError" id="SecretError">
                                <?php echo htmlspecialchars($SecretCodeError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="SecurityQuestion">Recovery Question: </label></td>
                        <td>
                            <select id="SecurityQuestion" name="SecurityQuestion">

                                <option value="">Select a Question</option>

                                <option value="What was the name of your first school?"
                                    <?php if ($SecurityQuestion == "What was the name of your first school?") echo "selected"; ?>>
                                    What was the name of your first school?
                                </option>

                                <option value="What is the name of your best friend?"
                                    <?php if ($SecurityQuestion == "What is the name of your best friend?") echo "selected"; ?>>
                                    What is the name of your best friend?
                                </option>

                                <option value="What is your birthplace?"
                                    <?php if ($SecurityQuestion == "What is your birthplace?") echo "selected"; ?>>
                                    What is your birthplace?
                                </option>

                            </select>

                            <span class="securityQError" id="SecurityQError">
                                <?php echo htmlspecialchars($SecurityQuestionError); ?>
                            </span>
                        </td>
                    </tr>

                    <tr>
                        <td><label for="SecurityAnswer">Recovery Answer: </label></td>
                        <td>
                            <input type="text" id="SecurityAnswer" name="SecurityAnswer"
                                   placeholder="e.g. St. Joseph">

                            <span class="securityAnsError" id="SecurityAnsError">
                                <?php echo htmlspecialchars($SecurityAnswerError); ?>
                            </span>
                        </td>
                    </tr>

                </table>
            </fieldset>


            <div class="form-buttons">
                <input type="submit" id="submit" name="submit" value="Register">
                <input type="reset" id="reset" value="Reset">
            </div>

        </form>

        <div class="auth-footer">
            Already registered? <a href="AdminLogin.php">Sign in</a>
            <br><br>
            <a href="../../../index.php">Back to Home</a>
        </div>

    </div>
    <script src="../JS/checkUnique.js?v=3"></script>
</body>
</html>