<?php
include "../../Controller/RegistrationController.php";
?>

<!DOCTYPE html>
<html lang="en-US">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Department Manager Registration Page</title>

    <link rel="stylesheet" href="../Design/Registration.css">
    <script src="../JS/Registration.js"></script>
    <script src="../JS/checkUser.js"></script>
</head>

<body class="team-lead">
    <div class="container">

        <img src="../img/ems-logo.jpg" alt="EMS Logo" id="logo">

        <div class="header">
            <h1>Department Manager Registration Form</h1>
        </div>

        <div class="topnav">
            <a href="../../../index.php">Home</a>
            <a href="Login.php" class="active">Portal</a>
        </div>

        <br>

        <form method="post" action="" enctype="multipart/form-data"
              onsubmit="return validateTeamLeadForm()"
              onreset="clearAllErrors()">

            <fieldset>
                <legend>Personal Information</legend>

                <table>
                    <tr>
                        <td>
                            <label for="FullName">Full Name:</label>
                        </td>
                        <td>
                            <input type="text" name="FullName" id="FullName"
                                   placeholder="Enter Your Name"
                                   value="<?php echo htmlspecialchars($Name); ?>">

                            <p class="error" id="FullNameError">
                                <?php echo $NameError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Email">Email:</label>
                        </td>
                        <td>
                            <input type="email" name="Email" id="Email"
                                   placeholder="Enter Your Email"
                                   value="<?php echo htmlspecialchars($Email); ?>">

                            <p class="error" id="EmailError">
                                <?php echo $EmailError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="PhnNum">Phone Number:</label>
                        </td>
                        <td>
                            <input type="text" name="PhnNum" id="PhnNum"
                                   placeholder="Enter Your Phone Number"
                                   value="<?php echo htmlspecialchars($Phone); ?>">

                            <p class="error" id="PhoneError">
                                <?php echo $PhoneError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>Gender:</td>
                        <td>
                            <input type="radio" name="gender" id="male"
                                   value="Male"
                                   <?php if ($gender == "Male") echo "checked"; ?>>
                            <label for="male">Male</label>

                            <input type="radio" name="gender" id="female"
                                   value="Female"
                                   <?php if ($gender == "Female") echo "checked"; ?>>
                            <label for="female">Female</label>

                            <p class="error" id="GenderError">
                                <?php echo $GenderError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="dept">Select Department:</label>
                        </td>
                        <td>
                            <select name="dept" id="dept">
                                <option value="">Select Department</option>

                                <option value="Software Engineering"
                                    <?php if ($dept == "Software Engineering") echo "selected"; ?>>
                                    Software Engineering
                                </option>

                                <option value="Finance"
                                    <?php if ($dept == "Finance") echo "selected"; ?>>
                                    DevOps
                                </option>

                                <option value="Marketing"
                                    <?php if ($dept == "Marketing") echo "selected"; ?>>
                                    Software Quality Assurance
                                </option>

                                <!-- <option value="Cybersecurity"
                                    <?php if ($dept == "Cybersecurity") echo "selected"; ?>>
                                    Cybersecurity
                                </option> -->
                            </select>

                            <p class="error" id="DeptError">
                                <?php echo $DeptError; ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <br>

            <fieldset>
                <legend>Account</legend>

                <table>
                    <tr>
                        <td>
                            <label for="username">Username:</label>
                        </td>
                        <td>
                            <input type="text" name="username" id="username"
                                   placeholder="4-15 characters"
                                   value="<?php echo htmlspecialchars($username); ?>" oninput="checkUser()">

                            <p class="error" id="userresponse">
                                <?php echo $UsernameError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="password">Password:</label>
                        </td>
                        <td>
                            <input type="password" name="password" id="password"
                                   placeholder="Enter Your Password">

                            <p class="error" id="PasswordError">
                                <?php echo $PasswordError; ?>
                            </p>
                        </td>
                    </tr>

                    <tr>
                        <td>
                            <label for="Conpassword">Confirm Password:</label>
                        </td>
                        <td>
                            <input type="password" name="Conpassword" id="Conpassword"
                                   placeholder="Re-enter Password">

                            <p class="error" id="ConfirmPasswordError">
                                <?php echo $ConfirmPasswordError; ?>
                            </p>
                        </td>
                    </tr>
                </table>
            </fieldset>

            <div id="ResultText">
                <?php echo $ResultText; ?>
            </div>

            <br>

            <input type="submit" id="submit" value="Register">
            <input type="reset" id="reset" value="Reset">
        </form>

        <p id="login">
            Already have an account? <a href="Login.php">Login</a>
        </p>
    </div>

    <div class="footer">
        <h5>Created By MD Afsan Abid</h5>
    </div>
</body>
</html>