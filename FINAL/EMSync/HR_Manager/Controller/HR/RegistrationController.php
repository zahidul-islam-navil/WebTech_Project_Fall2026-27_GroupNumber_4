<?php
require_once __DIR__ . "/../../Model/db.php";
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

function validateEmployeeID($EmployeeID)
{
    if($EmployeeID == "")
    {
        return "Employee ID Is Required";
    }
    if(!preg_match("/^(EMP|HR)-[0-9]{4}$/", $EmployeeID))
    {
        return "Enter an ID like EMP-1042 or HR-1001";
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
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$Phone))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateEmergencyContact($EmergencyContact)
{
    if($EmergencyContact == "")
    {
        return "Emergency Contact Required";
    }
    if(!preg_match("/^(?:\+88|88)?01[3-9]\d{8}$/",$EmergencyContact))
    {
        return "Enter a valid Bangladeshi number (e.g. 01712345678 or +8801712345678)";
    }
    return "";
}

function validateDepartment($Department)
{
    if($Department == "")
    {
        return "Department Is Required";
    }
    if($Department != "Software Engineering" && $Department != "Human Resources" && $Department != "Finance" && $Department != "Marketing" && $Department != "Administration")
    {
        return "Select a valid Department";
    }
    return "";
}



function validateGender($Gender)
{
    if($Gender == "")
    {
        return "Gender Is Required";
    }
    if($Gender != "Male" && $Gender != "Female" && $Gender != "Other")
    {
        return "Select a valid Gender";
    }
    return "";
}

function validateDateOfBirth($DateOfBirth)
{
    if($DateOfBirth == "")
    {
        return "Date Of Birth Is Required";
    }
    if(!preg_match("/^[0-9]{4}-[0-9]{2}-[0-9]{2}$/", $DateOfBirth))
    {
        return "Enter a valid date";
    }
    $Parts = explode("-", $DateOfBirth);
    if(!checkdate($Parts[1], $Parts[2], $Parts[0]) || $DateOfBirth >= date("Y-m-d"))
    {
        return "Enter a valid date before today";
    }
    return "";
}

function validateBloodGroup($BloodGroup)
{
    if($BloodGroup == "")
    {
        return "Blood Group Is Required";
    }
    if($BloodGroup != "A+" && $BloodGroup != "A-" && $BloodGroup != "B+" && $BloodGroup != "B-" && $BloodGroup != "AB+" && $BloodGroup != "AB-" && $BloodGroup != "O+" && $BloodGroup != "O-")
    {
        return "Select a valid Blood Group";
    }
    return "";
}

function validateAddress($Address)
{
    if($Address == "")
    {
        return "Address Is Required";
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
    if(!preg_match("/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[\W_]).{8,}$/",$Password))
    {
        return "Password must contain an uppercase letter, a lowercase letter, a number and a special character";
    }
    return "";
}

function validateConfirmPassword($ConfirmPassword, $Password)
{
    if($ConfirmPassword == "")
    {
        return "Confirm Password Is Required";
    }
    if($ConfirmPassword !== $Password)
    {
        return "Passwords do not match";
    }
    return "";
}

function validateTerms($Terms)
{
    if($Terms == "")
    {
        return "Terms Is Required";
    }
    if($Terms != "yes")
    {
        return "Please agree to the terms";
    }
    return "";
}

$Name = $EmployeeID = $Email = $Phone = $EmergencyContact = "";
$Department = $Gender = $DateOfBirth = $BloodGroup = $Address = "";
$Password = $ConfirmPassword = $Terms = "";

$NameError = $EmployeeIDError = $EmailError = $PhoneError = $EmergencyContactError = "";
$DepartmentError = $GenderError = $DateOfBirthError = "";
$BloodGroupError = $AddressError = $PasswordError = $ConfirmPasswordError = $TermsError = "";
$RegistrationMessage = "";

// AJAX HR Manager ID Check
if(isset($_POST["checkUser"]))
{
    $EmployeeID = trim($_POST["regId"] ?? "");
    $EmployeeIDError = validateEmployeeID($EmployeeID);

    if($EmployeeIDError == "")
    {
        $db = new Database();

        if($db->hrIdExists($EmployeeID))
        {
            $EmployeeIDError = "HR Manager ID Already Exists";
        }
    }

    echo $EmployeeIDError == ""
        ? "<span style='color:green;'>HR Manager ID Available</span>"
        : $EmployeeIDError;

    exit();
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["regName"] ?? "");
    $EmployeeID = trim($_POST["regId"] ?? "");
    $Email = trim($_POST["regEmail"] ?? "");
    $Phone = trim($_POST["regPhone"] ?? "");
    $EmergencyContact = trim($_POST["regEmergency"] ?? "");
    $Department = trim($_POST["regDepartment"] ?? "");
    
    $Gender = trim($_POST["regGender"] ?? "");
    $DateOfBirth = trim($_POST["regDob"] ?? "");
    $BloodGroup = trim($_POST["regBlood"] ?? "");
    $Address = trim($_POST["regAddress"] ?? "");
    $Password = $_POST["regpassword"] ?? "";
    $ConfirmPassword = $_POST["regConfirm"] ?? "";
    $Terms = trim($_POST["regTerms"] ?? "");

    $NameError = validateName($Name);
    $EmployeeIDError = validateEmployeeID($EmployeeID);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $EmergencyContactError = validateEmergencyContact($EmergencyContact);
    $DepartmentError = validateDepartment($Department);
    
    $GenderError = validateGender($Gender);
    $DateOfBirthError = validateDateOfBirth($DateOfBirth);
    $BloodGroupError = validateBloodGroup($BloodGroup);
    $AddressError = validateAddress($Address);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($ConfirmPassword, $Password);
    $TermsError = validateTerms($Terms);

       if($NameError == "" && $EmployeeIDError == "" && $EmailError == "" &&
   $PhoneError == "" && $EmergencyContactError == "" && $DepartmentError == "" &&
   $GenderError == "" && $DateOfBirthError == "" &&
   $BloodGroupError == "" && $AddressError == "" && $PasswordError == "" &&
   $ConfirmPasswordError == "" && $TermsError == "")
    {
        $db = new Database();

        if($db->userExist($EmployeeID, $Email))
        {
            $RegistrationMessage = "Employee ID or Email Already Exists";
        }
        else
        {
          if($db->createuser($EmployeeID, $Name, $Email, $Phone,
                   $EmergencyContact, $Department,
                   $Gender, $DateOfBirth, $BloodGroup,
                   $Address, $Password))
            {
                header("Location: hr_login.php");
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

