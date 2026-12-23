<?php
require_once __DIR__ . "/../Model/db.php";
function validateName($Name)
{
    if($Name == "")
    {
        return "Name Required";
    }
    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "Name must start with a letter and contain only letters, spaces or dots (3-50 characters)";
    }
    return "";
}

function validateEmployeeId($EmployeeId)
{
    if($EmployeeId == "")
    {
        return "Employee ID Is Required";
    }
    if(!preg_match("/^EMP-\d{3}$/", $EmployeeId))
    {
        return "Employee ID Must be in the format EMP-XXX, where XXX is a three-digit number";
    }
    return "";
}

function validateEmail($Email)
{
    if($Email == "")
    {
        return "Email Is Required";
    }
    if(!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Enter a Valid Email Address";
    }
    return "";
}

function validatePhone($Phone)
{
    if($Phone == "")
    {
        return "Phone Number Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/", $Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateDepartment($Department)
{
    if($Department == "")
    {
        return "Select Department";
    }
    return "";
}

function validatePosition($Position)
{
    if($Position == "")
    {
        return "Select Position";
    }
    return "";
}

function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Select Gender";
    }
    return "";
}

function validateDob($Dob)
{
    if($Dob == "")
    {
        return "Select Date of Birth";
    }
    if(strtotime($Dob) > strtotime("-18 years"))
    {
        return "Employee Must Be At Least 18 Years Old";
    }
    return "";
}

function validateBlood($Blood)
{
    if($Blood == "")
    {
        return "Select Blood Group";
    }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
    {
        return "Address Is Required";
    }
    if(strlen($Address) <= 4)
    {
        return "Address Must Be More Than 4 Characters";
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
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/", $Password))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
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

function validateTerms($Terms)
{
    if($Terms != "yes")
    {
        return "You Must Agree to the Terms";
    }
    return "";
}


$Name = $EmployeeId = $Email = $Phone = $Emergency = "";
$Department = $Position = $Gender = $Dob = $Blood = $Address = "";
$Password = $ConfirmPassword = $Terms = "";

$NameError = $EmployeeIdError = $EmailError = $PhoneError = $EmergencyError = "";
$DepartmentError = $PositionError = $GenderError = $DobError = $BloodError = "";
$AddressError = $PasswordError = $ConfirmPasswordError = $TermsError = "";
$RegistrationMessage = "";

// AJAX Employee ID Check
if(isset($_POST["checkUser"]))
{
    $EmployeeId = trim($_POST["regId"] ?? "");
    $EmployeeIdError = validateEmployeeId($EmployeeId);

    if($EmployeeIdError == "")
    {
        $db = new Database();

        if($db->userExist($EmployeeId, ""))
        {
            $EmployeeIdError = "Employee ID Already Exists";
        }
    }

    echo $EmployeeIdError == "" ? "<span style='color:green;'>Employee ID Available</span>" : $EmployeeIdError;

    exit();
}


if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["regName"] ?? "");
    $EmployeeId = trim($_POST["regId"] ?? "");
    $Email = trim($_POST["regEmail"] ?? "");
    $Phone = trim($_POST["regPhone"] ?? "");
    $Emergency = trim($_POST["regEmergency"] ?? "");
    $Department = trim($_POST["regDepartment"] ?? "");
    $Position = trim($_POST["regPosition"] ?? "");
    $Gender = trim($_POST["regGender"] ?? "");
    $Dob = trim($_POST["regDob"] ?? "");
    $Blood = trim($_POST["regBlood"] ?? "");
    $Address = trim($_POST["regAddress"] ?? "");
    $Password = $_POST["regPassword"] ?? "";
    $ConfirmPassword = $_POST["regConfirm"] ?? "";
    $Terms = $_POST["regTerms"] ?? "";

    $NameError = validateName($Name);
    $EmployeeIdError = validateEmployeeId($EmployeeId);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $EmergencyError = validatePhone($Emergency);
    $DepartmentError = validateDepartment($Department);
    $PositionError = validatePosition($Position);
    $GenderError = validateGender($Gender);
    $DobError = validateDob($Dob);
    $BloodError = validateBlood($Blood);
    $AddressError = validateAddress($Address);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
    $TermsError = validateTerms($Terms);

    if($NameError == "" && $EmployeeIdError == "" && $EmailError == "" &&
       $PhoneError == "" && $EmergencyError == "" && $DepartmentError == "" &&
       $PositionError == "" && $GenderError == "" && $DobError == "" &&
       $BloodError == "" && $AddressError == "" && $PasswordError == "" &&
       $ConfirmPasswordError == "" && $TermsError == "")
    {
        $db = new Database();
    
        if($db->userExist($EmployeeId, $Email))
        {
            $RegistrationMessage = "Employee ID or Email Already Exists";
        }
        else
        {
            if($db->createuser($EmployeeId, $Name, $Email, $Phone,$Emergency, $Department, $Position,$Gender, $Dob, $Blood, $Address,$Password))
            {
                header("Location: emp_login.php");
                exit();
            }
            else
            {
                $RegistrationMessage = "Registration Failed, try again";
            }
        }
    }
    else
    {
        $RegistrationMessage = "Please correct the errors above.";
    }
}
?>