
function checkUser()
{
    let username = document.getElementById("Username").value;
    let response = document.getElementById("UserError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.textContent = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.textContent = "Error" + this.responseText;
        }
    }

    xhttp.open("POST", "../../Controller/AdminRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUnique=1&field=UserName&value=" + encodeURIComponent(username));
}


function checkNid()
{
    let nid = document.getElementById("NidNumber").value;
    let response = document.getElementById("NidError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.textContent = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.textContent = "Error" + this.responseText;
        }
    }

    xhttp.open("POST", "../../Controller/AdminRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUnique=1&field=NidNumber&value=" + encodeURIComponent(nid));
}


function checkEmail()
{
    let email = document.getElementById("WorkEmail").value;
    let response = document.getElementById("EmailError");
    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function(){
        if(this.readyState == 4 && this.status == 200)
        {
            response.textContent = this.responseText;
        }
        else if(this.readyState == 4)
        {
            response.textContent = "Error" + this.responseText;
        }
    }

    xhttp.open("POST", "../../Controller/AdminRegistrationController.php", true);
    xhttp.setRequestHeader("Content-Type", "application/x-www-form-urlencoded");
    xhttp.send("checkUnique=1&field=WorkEmail&value=" + encodeURIComponent(email));
}


function clearUniqueErrors()
{
    document.getElementById("UserError").textContent = "";
    document.getElementById("NidError").textContent = "";
    document.getElementById("EmailError").textContent = "";
}
