<?php

require_once __DIR__ . "/../Model/admin_db.php";

function validateName($FullName)
{
    if($FullName == "")
    {
        return "Full Name Is Required";
    }

    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $FullName))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }

    return "";
}


function validateUserName($UserName)
{
    if($UserName == "")
    {
        return "Username Is Required";
    }

    if(!preg_match("/^[a-zA-Z0-9_]{4,20}$/", $UserName))
    {
        return "Username Must be 4-20 characters (letters, numbers, underscore)";
    }

    return "";
}


function validateDOB($DOB)
{
    if($DOB == "")
    {
        return "Date of Birth Is Required";
    }

    if(!preg_match("/^\d{4}-\d{2}-\d{2}$/", $DOB))
    {
        return "Enter a Valid Date of Birth";
    }

    $Date = explode("-", $DOB);

    if(!checkdate((int)$Date[1], (int)$Date[2], (int)$Date[0]))
    {
        return "Enter a Valid Date of Birth";
    }

    if($DOB >= date("Y-m-d"))
    {
        return "Date of Birth Must Be in the Past";
    }

    return "";
}


function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Gender Is Required";
    }

    if($Gender != "Male" && $Gender != "Female")
    {
        return "Select a Valid Gender";
    }

    return "";
}


function validateNidNumber($NidNumber)
{
    if($NidNumber == "")
    {
        return "NID Number Is Required";
    }

    if(!preg_match("/^(\d{10}|\d{13}|\d{17})$/", $NidNumber))
    {
        return "NID Number Must Contain 10, 13 or 17 Digits";
    }

    return "";
}


function validateEmail($WorkEmail)
{
    if($WorkEmail == "")
    {
        return "Work Email Is Required";
    }

    if(!filter_var($WorkEmail, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }

    if(!preg_match("/@emsync\.corp$/i", $WorkEmail))
    {
        return "Work Email Must End With @emsync.corp";
    }

    return "";
}


function validatePhone($MobileNumber)
{
    if($MobileNumber == "")
    {
        return "Mobile Number Is Required";
    }

    if(!preg_match("/^01[3-9]\d{8}$/", $MobileNumber))
    {
        return "Enter a Valid Bangladeshi Mobile Number";
    }

    return "";
}


function validatePassword($Password)
{
    if($Password == "")
    {
        return "Password Is Required";
    }

    if(strlen($Password) < 8)
    {
        return "Password Must be at least 8 characters";
    }

    if(!preg_match('/^(?=.*[A-Z])(?=.*\d)(?=.*[_@&$]).{8,}$/', $Password))
    {
        return "Password must contain an uppercase letter, a number and a special character (_, @, &, $)";
    }

    return "";
}


function validateConfirmPassword($Password, $ConfirmPassword)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }

    if($Password !== $ConfirmPassword)
    {
        return "Passwords Do Not Match";
    }

    return "";
}

function validateSecretCode($SecretCode)
{
    if($SecretCode == "")
    {
        return "Secret Code Is Required";
    }

    if($SecretCode != "EMSync@2026")
    {
        return "Invalid Secret Code";
    }

    return "";
}


function validateSecurityQuestion($SecurityQuestion)
{
    if($SecurityQuestion == "")
    {
        return "Select a Recovery Question";
    }

    if($SecurityQuestion != "What was the name of your first school?" &&
       $SecurityQuestion != "What is the name of your best friend?" &&
       $SecurityQuestion != "What is your birthplace?")
    {
        return "Invalid Recovery Question";
    }

    return "";
}


function validateSecurityAnswer($SecurityAnswer)
{
    if($SecurityAnswer == "")
    {
        return "Recovery Answer Is Required";
    }

    return "";
}



// Check Unique Fields

function validateUniqueValue($db, $Field, $Value)
{
    if($db->uniqueValueExists($Field, $Value))
    {
        if($Field == "UserName")
        {
            return "Username Already Exists";
        }

        if($Field == "NidNumber")
        {
            return "NID Number Already Exists";
        }

        if($Field == "WorkEmail")
        {
            return "Work Email Already Exists";
        }
    }

    return "";
}


// Local XAMPP development may check fields before entering the secret code.
function isLocalRegistration()
{
    return in_array($_SERVER["REMOTE_ADDR"] ?? "",
        array("127.0.0.1", "::1", "::ffff:127.0.0.1"), true);
}


// AJAX Request

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST" && isset($_POST["checkUnique"]))
{
    header("Content-Type: text/plain; charset=UTF-8");
    header("Cache-Control: no-store");

    $Field = $_POST["field"] ?? "";
    $Value = $_POST["value"] ?? "";
    $Code = $_POST["SecretCode"] ?? "";

    if(!is_string($Field) || !is_string($Value) || !is_string($Code))
    {
        http_response_code(400);
        exit();
    }

    $Value = trim($Value);

    if($Field == "UserName")
    {
        $Error = validateUserName($Value);
    }
    else if($Field == "NidNumber" || $Field == "WorkEmail")
    {
        // Outside localhost, require the registration secret code.
        if(!isLocalRegistration() && validateSecretCode($Code) != "")
        {
            http_response_code(403);
            exit();
        }

        $Error = $Field == "NidNumber" ?
            validateNidNumber($Value) : validateEmail($Value);
    }
    else
    {
        http_response_code(400);
        exit();
    }

    // Format validation is handled by the registration form on submission.
    if($Error == "")
    {
        try
        {
            $db = new Database();
            echo validateUniqueValue($db, $Field, $Value);
        }
        catch(mysqli_sql_exception $e)
        {
            http_response_code(500);
            echo "Unable to check this field. Please try again.";
        }
    }

    exit();
}


// Variable Initialization

$FullName = $UserName = $DOB = $Gender = $NidNumber = "";

$AdminID = "Generated automatically";

$WorkEmail = $MobileNumber = "";

$Password = $ConfirmPassword = $SecretCode = "";

$SecurityQuestion = $SecurityAnswer = "";



// Error Variable Initialization

$FullNameError = $UserNameError = $DOBError = "";

$GenderError = $NidNumberError = "";

$AdminIDError = $WorkEmailError = $MobileNumberError = "";

$PasswordError = $ConfirmPasswordError = $SecretCodeError = "";

$SecurityQuestionError = $SecurityAnswerError = "";



// Form Submission

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $FullName = trim($_POST["FullName"] ?? "");
    $UserName = trim($_POST["UserName"] ?? "");
    $DOB = $_POST["DOB"] ?? "";
    $Gender = $_POST["gender"] ?? "";
    $NidNumber = trim($_POST["NidNumber"] ?? "");

    $WorkEmail = trim($_POST["WorkEmail"] ?? "");
    $MobileNumber = trim($_POST["MobileNumber"] ?? "");

    $Password = $_POST["Password"] ?? "";
    $ConfirmPassword = $_POST["ConfirmPassword"] ?? "";
    $SecretCode = $_POST["SecretCode"] ?? "";

    $SecurityQuestion = $_POST["SecurityQuestion"] ?? "";
    $SecurityAnswer = trim($_POST["SecurityAnswer"] ?? "");



    // Validation Function Calls

    $FullNameError = validateName($FullName);
    $UserNameError = validateUserName($UserName);
    $DOBError = validateDOB($DOB);
    $GenderError = validateGender($Gender);
    $NidNumberError = validateNidNumber($NidNumber);
    $WorkEmailError = validateEmail($WorkEmail);
    $MobileNumberError = validatePhone($MobileNumber);

    $PasswordError = validatePassword($Password);

    $ConfirmPasswordError = validateConfirmPassword(
        $Password, $ConfirmPassword
    );

    $SecretCodeError = validateSecretCode($SecretCode);

    $SecurityQuestionError = validateSecurityQuestion($SecurityQuestion);
    $SecurityAnswerError = validateSecurityAnswer($SecurityAnswer);



    // Database Operations

    if($FullNameError == "" &&
       $UserNameError == "" &&
       $DOBError == "" &&
       $GenderError == "" &&
       $NidNumberError == "" &&
       $WorkEmailError == "" &&
       $MobileNumberError == "" &&
       $PasswordError == "" &&
       $ConfirmPasswordError == "" &&
       $SecretCodeError == "" &&
       $SecurityQuestionError == "" &&
       $SecurityAnswerError == "")
    {
        $db = new Database();

        $UserNameError = validateUniqueValue($db, "UserName", $UserName);
        $NidNumberError = validateUniqueValue($db, "NidNumber", $NidNumber);
        $WorkEmailError = validateUniqueValue($db, "WorkEmail", $WorkEmail);

        if($UserNameError == "" && $NidNumberError == "" && $WorkEmailError == "")
        {
            if($db->createuser(
                $FullName,
                $UserName,
                $DOB,
                $Gender,
                $NidNumber,
                $WorkEmail,
                $MobileNumber,
                $Password,
                $SecurityQuestion,
                $SecurityAnswer
            ))
            {
                header("Location: AdminLogin.php");
                exit();
            }

            else
            {
                // Another registration may have used the value in the meantime.
                $UserNameError = validateUniqueValue($db, "UserName", $UserName);
                $NidNumberError = validateUniqueValue($db, "NidNumber", $NidNumber);
                $WorkEmailError = validateUniqueValue($db, "WorkEmail", $WorkEmail);

                if($UserNameError == "" && $NidNumberError == "" && $WorkEmailError == "")
                {
                    $UserNameError = "Registration Failed, Try Again";
                }
            }
        }
    }
}

?>
