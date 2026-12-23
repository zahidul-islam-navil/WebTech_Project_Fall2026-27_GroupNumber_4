function checkUnique(field, inputID, errorID)
{
    let input = document.getElementById(inputID);
    let response = document.getElementById(errorID);
    let value = input.value.trim();
    let secret = document.getElementById("SecretCode").value;

    response.textContent = "";

    if(field == "UserName" && !/^[a-zA-Z0-9_]{4,20}$/.test(value))
    {
        return;
    }

    if(field == "NidNumber" && !/^(\d{10}|\d{13}|\d{17})$/.test(value))
    {
        return;
    }

    if(field == "WorkEmail" && !/^[^\s@]+@emsync\.corp$/i.test(value))
    {
        return;
    }

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4)
        {
            // Ignore a response if the field has changed.
            if(input.value.trim() != value ||
               (field != "UserName" && document.getElementById("SecretCode").value != secret))
            {
                return;
            }

            if(this.status == 200)
            {
                response.textContent = this.responseText;
            }
            else if(this.status != 403)
            {
                response.textContent = "Unable to check this field. Please try again.";
            }
        }
    };

    xhttp.open("POST", "../../Controller/AdminRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUnique=1&field=" + encodeURIComponent(field) +
               "&value=" + encodeURIComponent(value) +
               "&SecretCode=" + encodeURIComponent(field == "UserName" ? "" : secret));
}


function checkUser()
{
    checkUnique("UserName", "Username", "UserError");
}


function checkNID()
{
    checkUnique("NidNumber", "NidNumber", "NidError");
}


function checkEmail()
{
    checkUnique("WorkEmail", "WorkEmail", "EmailError");
}


function checkPrivateFields()
{
    checkNID();
    checkEmail();
}


function clearUniqueErrors()
{
    document.getElementById("UserError").textContent = "";
    document.getElementById("NidError").textContent = "";
    document.getElementById("EmailError").textContent = "";
}
