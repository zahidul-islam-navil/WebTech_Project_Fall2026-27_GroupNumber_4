<?php

function adminPost($Name)
{
    $Value = $_POST[$Name] ?? "";
    return is_string($Value) ? trim($Value) : "";
}


function adminGet($Name)
{
    $Value = $_GET[$Name] ?? "";
    return is_string($Value) ? trim($Value) : "";
}


function adminID($Value)
{
    return ctype_digit($Value) && (int)$Value > 0 ? (int)$Value : 0;
}


function adminRedirect($Page, $Message)
{
    $_SESSION["admin_message"] = $Message;
    header("Location: " . $Page);
    exit();
}


function adminEscape($Value)
{
    return htmlspecialchars((string)$Value, ENT_QUOTES, "UTF-8");
}
