// Check the unique registration fields without reloading the page.

let uniqueFields = {
    UserName: { input: "Username", error: "UserError" },
    NidNumber: { input: "NidNumber", error: "NidError" },
    WorkEmail: { input: "WorkEmail", error: "EmailError" }
};


function checkUnique(field)
{
    let item = uniqueFields[field];
    let input = document.getElementById(item.input);
    let response = document.getElementById(item.error);
    let value = input.value.trim();
    let secret = document.getElementById("SecretCode").value;

    clearTimeout(item.timer);

    if(item.request)
    {
        item.request.abort();
        item.request = null;
    }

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

    item.timer = setTimeout(function()
    {
        let xhttp = new XMLHttpRequest();
        item.request = xhttp;

        xhttp.onreadystatechange = function()
        {
            if(this.readyState == 4 && item.request === xhttp &&
               input.value.trim() == value &&
               (field == "UserName" || document.getElementById("SecretCode").value == secret))
            {
                if(this.status == 200)
                {
                    response.textContent = this.responseText;
                }
                else if(this.status != 403 && this.status != 0)
                {
                    response.textContent = "Unable to check this field. Please try again.";
                }

                item.request = null;
            }
        };

        xhttp.open("POST", "../../Controller/AdminRegistrationController.php", true);
        xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
        xhttp.send("checkUnique=1&field=" + encodeURIComponent(field) +
                   "&value=" + encodeURIComponent(value) +
                   (field == "UserName" ? "" : "&SecretCode=" + encodeURIComponent(secret)));
    }, 300);
}


function checkPrivateFields()
{
    checkUnique("NidNumber");
    checkUnique("WorkEmail");
}


document.getElementById("adminRegisterForm").addEventListener("reset", function()
{
    for(let field in uniqueFields)
    {
        let item = uniqueFields[field];
        clearTimeout(item.timer);

        if(item.request)
        {
            item.request.abort();
            item.request = null;
        }

        document.getElementById(item.error).textContent = "";
    }
});
