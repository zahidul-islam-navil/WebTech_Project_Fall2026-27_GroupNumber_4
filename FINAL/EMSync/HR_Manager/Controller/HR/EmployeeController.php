<?php
session_start();

if(!isset($_SESSION["employee_id"]) ||
   !isset($_SESSION["hr_id"]))
{
    header("Location: hr_login.php");
    exit();
}

require_once __DIR__ . "/../../Model/db.php";

$db = new Database();

if(!isset($_SESSION["employee_token"]))
{
    $_SESSION["employee_token"] = bin2hex(random_bytes(32));
}

function validateEmployeeID($EmployeeID)
{
    if($EmployeeID == "")
    {
        return "Employee ID Is Required";
    }

    if(!preg_match("/^EMP-[0-9]{3}$/", $EmployeeID))
    {
        return "Enter an ID like EMP-101";
    }

    return "";
}

function validateName($Name)
{
    if($Name == "")
    {
        return "Name Required";
    }

    if(!preg_match("/^[a-zA-Z][a-zA-Z .]{2,49}$/", $Name))
    {
        return "Enter a valid Name";
    }

    return "";
}

function validateDepartment($Department)
{
    if(!in_array($Department, array("HR", "IT", "Finance", "Marketing"), true))
    {
        return "Select a valid Department";
    }

    return "";
}

function validatePosition($Position)
{
    if($Position == "")
    {
        return "Position Is Required";
    }

    if(strlen($Position) > 50)
    {
        return "Position is too long";
    }

    return "";
}

$EmployeeID = "";
$Name = "";
$Department = "";
$Position = "";
$Email = "";
$Phone = "";
$Emergency = "";
$Gender = "";
$DOB = "";
$BloodGroup = "";
$Address = "";

$EmployeeIDError = "";
$NameError = "";
$DepartmentError = "";
$PositionError = "";
$Message = "";
$EditMode = false;

if(isset($_GET["edit"]))
{
    $EmployeeID = trim($_GET["edit"]);

    $Employee = $db->getEmployeeById($EmployeeID);

    if($Employee)
    {
        $EditMode = true;

        $Name = $Employee["name"];
        $Department = $Employee["department"];
        $Position = $Employee["position"];
    }
    else
    {
        $EmployeeID = "";
        $Message = "Employee not found";
    }
}

if(($_SERVER["REQUEST_METHOD"] ?? "") == "POST")
{
    $Token = $_POST["employee_token"] ?? "";

    if(!is_string($Token) ||
       !hash_equals($_SESSION["employee_token"], $Token))
    {
        http_response_code(403);
        exit("Invalid form request");
    }

    $Action = $_POST["action"] ?? "";
    $EmployeeID = trim($_POST["empid"] ?? "");

    $EmployeeIDError = validateEmployeeID($EmployeeID);

    if($Action == "delete")
    {
        if($EmployeeIDError == "")
        {
            if($db->removeEmployee($EmployeeID))
            {
                $Message = "Employee deleted successfully";
                $EmployeeID = "";
            }
            else
            {
                $Message = "Unable to delete employee. Related records may exist.";
            }
        }
    }
    else if($Action == "create" || $Action == "update")
    {
        $Name = trim($_POST["empname"] ?? "");
        $Department = trim($_POST["empdepartment"] ?? "");
        $Position = trim($_POST["empposition"] ?? "");

        $EditMode = ($Action == "update");

        $NameError = validateName($Name);
        $DepartmentError = validateDepartment($Department);
        $PositionError = validatePosition($Position);

        if($EmployeeIDError == "" &&
           $NameError == "" &&
           $DepartmentError == "" &&
           $PositionError == "")
        {
            if($Action == "update")
            {
                if(!$db->getEmployeeById($EmployeeID))
                {
                    $Message = "Employee not found";
                }
                else if($db->updateEmployee($EmployeeID, $Name,
                                            $Department, $Position))
                {
                   $Message = "Employee updated successfully";
                            $EditMode = false;

                            $EmployeeID = "";
                            $Name = "";
                            $Department = "";
                            $Position = "";
                }
                else
                {
                    $Message = "Failed to update employee";
                }
            }
            else
            {
                $Email = trim($_POST["email"] ?? "");
                $Phone = trim($_POST["phone"] ?? "");
                $Emergency = trim($_POST["emergency_contact"] ?? "");
                $Gender = trim($_POST["gender"] ?? "");
                $DOB = trim($_POST["dob"] ?? "");
                $BloodGroup = trim($_POST["blood_group"] ?? "");
                $Address = trim($_POST["address"] ?? "");
                $Password = $_POST["password"] ?? "";

                $ValidDate = DateTime::createFromFormat("Y-m-d", $DOB);

                if(!filter_var($Email, FILTER_VALIDATE_EMAIL) ||
                   strlen($Email) > 255)
                {
                    $Message = "Enter a valid email";
                }
                else if(!preg_match("/^[0-9+ -]{7,20}$/", $Phone) ||
                        !preg_match("/^[0-9+ -]{7,20}$/", $Emergency))
                {
                    $Message = "Enter valid contact numbers";
                }
                else if(!in_array($Gender, array("Male", "Female", "Other"), true))
                {
                    $Message = "Select a valid gender";
                }
                else if(!$ValidDate ||
                        $ValidDate->format("Y-m-d") != $DOB ||
                        $DOB > date("Y-m-d"))
                {
                    $Message = "Enter a valid date of birth";
                }
                else if(!in_array($BloodGroup,
                        array("A+", "A-", "B+", "B-",
                              "AB+", "AB-", "O+", "O-"), true))
                {
                    $Message = "Select a valid blood group";
                }
                else if($Address == "")
                {
                    $Message = "Address Is Required";
                }
                else if(strlen($Password) < 8 || strlen($Password) > 72)
                {
                    $Message = "Password must contain 8-72 bytes";
                }
                else if($db->employeeExists($EmployeeID, $Email))
                {
                    $Message = "Employee ID or Email already exists";
                }
                else
                {
                    try
                    {
                        if($db->createEmployee($EmployeeID, $Name,
                                              $Email, $Phone, $Emergency,
                                              $Department, $Position,
                                              $Gender, $DOB, $BloodGroup,
                                              $Address, $Password))
                        {
                            $Message = "Employee created successfully";
                        }
                        else
                        {
                            $Message = "Failed to create employee";
                        }
                    }
                    catch(mysqli_sql_exception $e)
                    {
                        $Message = "Unable to create employee";
                    }
                }
            }
        }
    }
    else
    {
        $Message = "Invalid employee action";
    }
}

$employees = $db->getAllEmployees();
?>