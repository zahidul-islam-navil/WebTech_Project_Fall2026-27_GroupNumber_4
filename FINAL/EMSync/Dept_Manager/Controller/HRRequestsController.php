<?php

require_once __DIR__ . "/../Model/db.php";

session_start();


// Check whether the manager is logged in
if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] != true ||
    empty($_SESSION["user_id"])
)
{
    header("Location: Login.php");
    exit();
}


$managerId = (int) $_SESSION["user_id"];


// Create a token for the form
if (empty($_SESSION["hr_token"]))
{
    $_SESSION["hr_token"] = bin2hex(random_bytes(32));
}


// Validate request type
function validateRequestType($requestType)
{
    if ($requestType == "")
    {
        return "Please select a request type";
    }

    if ($requestType != "hire" && $requestType != "transfer")
    {
        return "Please select a valid request type";
    }

    return "";
}


// Validate designation or role
function validateRole($reqRole)
{
    if ($reqRole == "")
    {
        return "Please enter the designation or role";
    }

    if (strlen($reqRole) < 3)
    {
        return "Designation or role must be at least 3 characters";
    }

    if (strlen($reqRole) > 100)
    {
        return "Designation or role must not exceed 100 characters";
    }

    return "";
}


// Validate role description
function validateReason($reqReason)
{
    if ($reqReason == "")
    {
        return "Please enter the role description";
    }

    if (strlen($reqReason) < 10)
    {
        return "Description must be at least 10 characters";
    }

    return "";
}


// Form values
$requestType = "";
$reqRole = "";
$reqReason = "";


// Error messages
$ReqTypeError = "";
$ReqRoleError = "";
$ReqReasonError = "";
$Message = "";


// Process the form
if (
    ($_SERVER["REQUEST_METHOD"] ?? "") == "POST" &&
    isset($_POST["submitRequest"])
)
{
    $requestType = trim($_POST["requestType"] ?? "");
    $reqRole = trim($_POST["reqRole"] ?? "");
    $reqReason = trim($_POST["reqReason"] ?? "");
    $token = $_POST["csrf_token"] ?? "";

    $ReqTypeError = validateRequestType($requestType);
    $ReqRoleError = validateRole($reqRole);
    $ReqReasonError = validateReason($reqReason);

    if (
        !is_string($token) ||
        !hash_equals($_SESSION["hr_token"], $token)
    )
    {
        $Message = "The request could not be verified. Please try again.";
    }
    else if (
        $ReqTypeError == "" &&
        $ReqRoleError == "" &&
        $ReqReasonError == ""
    )
    {
        // Convert the form value to the database value
        if ($requestType == "hire")
        {
            $databaseType = "New Hire";
        }
        else
        {
            $databaseType = "Transfer";
        }

        $db = new Database();

        if ($db->createHRRequest(
            $managerId,
            $databaseType,
            $reqRole,
            $reqReason
        ))
        {
            $Message = "HR request saved and assigned to your department HR manager.";

            $requestType = "";
            $reqRole = "";
            $reqReason = "";
        }
        else
        {
            $Message = "The request could not be assigned. Check that your department has an HR manager and that your account is linked to the correct department.";
        }
    }
    else
    {
        $Message = "Please fix the errors shown above.";
    }
}

?>