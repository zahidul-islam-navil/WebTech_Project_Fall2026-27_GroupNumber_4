<?php

require_once __DIR__ . "/AdminHelpers.php";
require_once __DIR__ . "/../Model/admin_db.php";

if(session_status() != PHP_SESSION_ACTIVE)
{
    session_start();
}


// Common Login Check

$DirectController = basename(dirname($_SERVER["SCRIPT_NAME"] ?? "")) == "Controller";
$LoginPage = $DirectController ? "../View/Pages/AdminLogin.php" : "AdminLogin.php";

if(empty($_SESSION["admin_logged_in"]) || empty($_SESSION["admin_id"]))
{
    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}

$db = new Database();

$AdminID = (int)$_SESSION["admin_id"];
$Admin = $db->getAdmin($AdminID);

if(!$Admin)
{
    unset($_SESSION["admin_logged_in"], $_SESSION["admin_id"], $_SESSION["admin_username"],
          $_SESSION["admin_message"]);

    if(($_GET["ajax"] ?? "") === "1")
    {
        http_response_code(401);
        exit();
    }

    header("Location: " . $LoginPage);
    exit();
}

$Message = $_SESSION["admin_message"] ?? "";
unset($_SESSION["admin_message"]);


function validateName($FullName)
{
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
    {
        return "Name Must Contain 3-50 Letters, Spaces or Dots";
    }

    return "";
}


function validateDOB($DOB)
{
    $Date = DateTime::createFromFormat("!Y-m-d", $DOB);

    if(!$Date || $Date->format("Y-m-d") != $DOB || $DOB >= date("Y-m-d") || substr($DOB, 0, 4) == "0000")
    {
        return "Enter a Valid Date of Birth in the Past";
    }

    return "";
}


function validateGender($Gender)
{
    if($Gender != "Male" && $Gender != "Female")
    {
        return "Select a Valid Gender";
    }

    return "";
}


function validateEmail($WorkEmail)
{
    if(strlen($WorkEmail) > 100 || !filter_var($WorkEmail, FILTER_VALIDATE_EMAIL) ||
       !preg_match("/@emsync\.corp$/i", $WorkEmail))
    {
        return "Enter a Valid Work Email Ending With @emsync.corp";
    }

    return "";
}


function validatePhone($MobileNumber)
{
    if(!preg_match("/^01[3-9]\d{8}$/", $MobileNumber))
    {
        return "Enter a Valid Bangladeshi Mobile Number";
    }

    return "";
}


function validatePassword($Password)
{
    if(strlen($Password) < 8 ||
       !preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[_@&$]).{8,}$/', $Password))
    {
        return "Password Must Contain an Uppercase Letter, Number and Special Character (_, @, &, $)";
    }

    return "";
}


function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($Password !== $ConfirmPassword)
    {
        return "Passwords Do Not Match";
    }

    return "";
}


// Variable Initialization

$FullName = $Admin["FullName"];
$DOB = $Admin["DOB"];
$Gender = $Admin["Gender"];
$WorkEmail = $Admin["WorkEmail"];
$MobileNumber = $Admin["MobileNumber"];
$SecurityQuestion = $Admin["SecurityQuestion"];

$Questions = array(
    "What was the name of your first school?",
    "What is the name of your best friend?",
    "What is your birthplace?"
);

$FullNameError = $DOBError = $GenderError = "";
$WorkEmailError = $MobileNumberError = "";
$CurrentPasswordError = $PasswordError = $ConfirmPasswordError = "";
$RecoveryPasswordError = $SecurityQuestionError = $SecurityAnswerError = "";


// Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Action = adminPost("action");

    if($Action == "profile")
    {
        $FullName = adminPost("FullName");
        $DOB = adminPost("DOB");
        $Gender = adminPost("gender");
        $WorkEmail = adminPost("WorkEmail");
        $MobileNumber = adminPost("MobileNumber");

        $FullNameError = validateName($FullName);
        $DOBError = validateDOB($DOB);
        $GenderError = validateGender($Gender);
        $WorkEmailError = validateEmail($WorkEmail);
        $MobileNumberError = validatePhone($MobileNumber);

        if($FullNameError == "" && $DOBError == "" && $GenderError == "" &&
           $WorkEmailError == "" && $MobileNumberError == "")
        {
            try
            {
                if($db->updateProfile($AdminID, $FullName, $DOB, $Gender, $WorkEmail, $MobileNumber))
                {
                    adminRedirect("AdminProfile.php", "Profile Updated Successfully");
                }

                $Message = "Profile Could Not Be Updated";
            }
            catch(mysqli_sql_exception $e)
            {
                if($e->getCode() == 1062)
                {
                    $WorkEmailError = "Work Email Already Exists";
                }
                else
                {
                    $Message = "Profile Could Not Be Updated";
                }
            }
        }
    }

    else if($Action == "password")
    {
        $CurrentPassword = $_POST["CurrentPassword"] ?? "";
        $Password = $_POST["Password"] ?? "";
        $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";

        if(!is_string($CurrentPassword) || !$db->verifyAdminPassword($AdminID, $CurrentPassword))
        {
            $CurrentPasswordError = "Current Password Is Incorrect";
        }

        $PasswordError = is_string($Password) ? validatePassword($Password) : "Enter a Valid Password";
        $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);

        if($CurrentPasswordError == "" && $PasswordError == "" && $ConfirmPasswordError == "")
        {
            if($db->updatePassword($AdminID, $Password))
            {
                session_regenerate_id(true);
                adminRedirect("AdminProfile.php", "Password Changed Successfully");
            }

            $Message = "Password Could Not Be Changed";
        }
    }

    else if($Action == "recovery")
    {
        $CurrentPassword = $_POST["RecoveryPassword"] ?? "";
        $SecurityQuestion = adminPost("SecurityQuestion");
        $SecurityAnswer = adminPost("SecurityAnswer");

        if(!is_string($CurrentPassword) || !$db->verifyAdminPassword($AdminID, $CurrentPassword))
        {
            $RecoveryPasswordError = "Current Password Is Incorrect";
        }

        if(!in_array($SecurityQuestion, $Questions, true))
        {
            $SecurityQuestionError = "Select a Valid Recovery Question";
        }

        if($SecurityAnswer == "")
        {
            $SecurityAnswerError = "Recovery Answer Is Required";
        }

        if($RecoveryPasswordError == "" && $SecurityQuestionError == "" && $SecurityAnswerError == "")
        {
            if($db->updateSecurityQuestion($AdminID, $SecurityQuestion, $SecurityAnswer))
            {
                adminRedirect("AdminProfile.php", "Recovery Information Updated Successfully");
            }

            $Message = "Recovery Information Could Not Be Updated";
        }
    }
}

?>
