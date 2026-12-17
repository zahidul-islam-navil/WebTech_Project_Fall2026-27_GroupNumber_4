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
    return "";
}

function validateImage($Image)
{
    if($Image == null || $Image["error"] == UPLOAD_ERR_NO_FILE)
    {
        return "Select a Profile Image";
    }
    if($Image["error"] != UPLOAD_ERR_OK)
    {
        return "Image Upload Failed";
    }
    if($Image["size"] > 2 * 1024 * 1024)
    {
        return "Image Must Not Exceed 2 MB";
    }

    $ImageInfo = @getimagesize($Image["tmp_name"]);

    if($ImageInfo == false ||
       ($ImageInfo["mime"] != "image/jpeg" &&
        $ImageInfo["mime"] != "image/png"))
    {
        return "Select a valid JPG or PNG image";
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
$Image = null;

$NameError = $EmployeeIdError = $EmailError = $PhoneError = $EmergencyError = "";
$DepartmentError = $PositionError = $GenderError = $DobError = $BloodError = "";
$AddressError = $ImageError = $PasswordError = $ConfirmPasswordError = $TermsError = "";
$RegistrationMessage = "";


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
    $Image = $_FILES["regImage"] ?? null;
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
    $ImageError = validateImage($Image);
    $PasswordError = validatePassword($Password);
    $ConfirmPasswordError = validateConfirmPassword($Password, $ConfirmPassword);
    $TermsError = validateTerms($Terms);

    if($NameError == "" && $EmployeeIdError == "" && $EmailError == "" &&
       $PhoneError == "" && $EmergencyError == "" && $DepartmentError == "" &&
       $PositionError == "" && $GenderError == "" && $DobError == "" &&
       $BloodError == "" && $AddressError == "" && $ImageError == "" &&
       $PasswordError == "" && $ConfirmPasswordError == "" && $TermsError == "")
    {
        $db = new Database();

        if($db->userExist($EmployeeId, $Email))
        {
            $RegistrationMessage = "Employee ID or Email Already Exists";
        }
        else
        {
            $ImageInfo = getimagesize($Image["tmp_name"]);

            if($ImageInfo["mime"] == "image/jpeg")
            {
                $Extension = ".jpg";
            }
            else
            {
                $Extension = ".png";
            }

            $ImageName = uniqid($EmployeeId . "_") . $Extension;
            $Target = __DIR__ . "/../../View/Images/employee_image/" . $ImageName;

            if(move_uploaded_file($Image["tmp_name"], $Target))
            {
                try
                {
                    $success = $db->createuser($EmployeeId, $Name, $Email, $Phone,
                                              $Emergency, $Department, $Position,
                                              $Gender, $Dob, $Blood, $Address,
                                              $ImageName, $Password);
                }
                catch(mysqli_sql_exception $e)
                {
                    $success = false;
                }

                if($success)
                {
                    header("Location: emp_login.php");
                    exit();
                }
                else
                {
                    unlink($Target);
                    $RegistrationMessage = "Registration Failed, try again";
                }
            }
            else
            {
                $ImageError = "Image Could Not Be Saved";
            }
        }
    }
    else
    {
        $RegistrationMessage = "Please correct the errors above.";
    }
}
?>