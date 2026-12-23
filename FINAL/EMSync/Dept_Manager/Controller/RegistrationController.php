<?php

require_once __DIR__ . "/../Model/db.php";


function validateName($Name)
{
    if ($Name == "")
    {
        return "Please enter the name";
    }

    if (!preg_match("/^[A-Za-z. ]+$/", $Name))
    {
        return "Name can contain only letters, spaces and dots";
    }

    return "";
}


function validateEmail($Email)
{
    if ($Email == "")
    {
        return "Please enter the email";
    }

    if (!filter_var($Email, FILTER_VALIDATE_EMAIL))
    {
        return "Please enter a valid email (example: name@aiub.edu)";
    }

    return "";
}


function validatePhone($Phone)
{
    if ($Phone == "")
    {
        return "Please enter the phone number";
    }

    if (!preg_match("/^01[3-9][0-9]{8}$/", $Phone))
    {
        return "Phone must be 11 digits and start with 013 - 019";
    }

    return "";
}


function validateGender($gender)
{
    if ($gender == "")
    {
        return "Please select the gender";
    }

    if ($gender != "Male" && $gender != "Female")
    {
        return "Please select a valid gender";
    }

    return "";
}


function validateDept($dept)
{
    $allowedDepts = array(
        "Software Engineering",
        "Finance",
        "Marketing",
    );

    if ($dept == "" || !in_array($dept, $allowedDepts, true))
    {
        return "Please select the department";
    }

    return "";
}


function validateUserName($username)
{
    if ($username == "")
    {
        return "Please enter a username";
    }

    if (strlen($username) < 4 || strlen($username) > 15)
    {
        return "Username must be 4 - 15 characters";
    }

    if (!preg_match("/^[A-Za-z][A-Za-z0-9_]{3,14}$/", $username))
    {
        return "Start with a letter; use only letters, numbers and underscore";
    }

    return "";
}


function validatePassword($password)
{
    if ($password == "")
    {
        return "Please enter a password";
    }

    if (strlen($password) < 8)
    {
        return "Password must be at least 8 characters";
    }

    if (!preg_match("/[A-Z]/", $password))
    {
        return "Password needs at least one uppercase letter";
    }

    if (!preg_match("/[a-z]/", $password))
    {
        return "Password needs at least one lowercase letter";
    }

    if (!preg_match("/[0-9]/", $password))
    {
        return "Password needs at least one number";
    }

    return "";
}


function validateConfirmPassword($password, $Conpassword)
{
    if ($Conpassword == "")
    {
        return "Please confirm the password";
    }

    if ($Conpassword !== $password)
    {
        return "Passwords do not match";
    }

    return "";
}

$Name = "";
$Email = "";
$Phone = "";
$gender = "";
$dept = "";
$username = "";
$password = "";
$Conpassword = "";



$NameError = "";
$EmailError = "";
$PhoneError = "";
$GenderError = "";
$DeptError = "";
$UsernameError = "";
$PasswordError = "";
$ConfirmPasswordError = "";

$ResultText = "";


if(isset($_POST["checkUser"]))
    {
       $UserName = trim($_POST["username"] ?? "");
       $UserNameError = validateUserName($UserName);
       if($UserNameError=="")
        {
             $db = new Database();
            if($db->userExist($UserName, ""))
                {
                    $UserNameError ="UserName Already Exist";
                }
        }
        echo $UserNameError =="" ? "<span class= 'success'> UserName Available  </span>" :$UserNameError;
        exit(); 

    }

if (isset($_POST["checkEmail"]))
{
    $Email = trim($_POST["email"] ?? "");
    $EmailError = validateEmail($Email);

    if ($EmailError == "")
    {
        $db = new Database();
        if ($db->userExist("", $Email))
        {
            $EmailError = "Email Already Exist";
        }
    }

    echo $EmailError == "" ? "<span class='success'>Email Available</span>" : $EmailError;
    exit();
}

if (($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Name = trim($_POST["FullName"] ?? "");
    $Email = trim($_POST["Email"] ?? "");
    $Phone = trim($_POST["PhnNum"] ?? "");
    $gender = trim($_POST["gender"] ?? "");
    $dept = trim($_POST["dept"] ?? "");
    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";
    $Conpassword = $_POST["Conpassword"] ?? "";

    $NameError = validateName($Name);
    $EmailError = validateEmail($Email);
    $PhoneError = validatePhone($Phone);
    $GenderError = validateGender($gender);
    $DeptError = validateDept($dept);
    $UsernameError = validateUserName($username);
    $PasswordError = validatePassword($password);
    $ConfirmPasswordError = validateConfirmPassword($password, $Conpassword);

    if (
        $NameError == "" &&
        $EmailError == "" &&
        $PhoneError == "" &&
        $GenderError == "" &&
        $DeptError == "" &&
        $UsernameError == "" &&
        $PasswordError == "" &&
        $ConfirmPasswordError == ""
    )
    {
        $db = new Database();

        if ($db->userExist($username, $Email))
        {
            $UsernameError = "Username or email already exists";
        }
        else
        {

            if ($db->createuser($Name, $Email, $Phone, $gender, $dept, $username, $password))
                {
                    header("Location: Login.php");
                    exit();
                }
                else
                {
                    $ResultText = "Registration failed, please try again";
                }
        }
    }
    else
    {
        $ResultText = "Please fix the errors marked in red.";
    }
}

?>