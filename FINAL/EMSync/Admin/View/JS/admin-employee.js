let employeeRequest;

function searchEmployees()
{
    let search = document.getElementById("search").value;
    let department = document.getElementById("department").value;
    let position = document.getElementById("position").value;
    let rows = document.getElementById("employeeRows");
    let count = document.getElementById("employeeCount");

    if(employeeRequest)
    {
        employeeRequest.abort();
    }

    let xhttp = new XMLHttpRequest();
    employeeRequest = xhttp;

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4 && this === employeeRequest)
        {
            if(this.status == 200)
            {
                try
                {
                    let employees = JSON.parse(this.responseText);
                    rows.textContent = "";

                    if(employees.length == 0)
                    {
                        let row = rows.insertRow();
                        let cell = row.insertCell();
                        cell.colSpan = 6;
                        cell.textContent = "No employees found.";
                    }

                    for(let employee of employees)
                    {
                        let row = rows.insertRow();
                        let fields = [
                            employee.employee_id, employee.name, employee.department,
                            employee.position, employee.email, employee.phone
                        ];

                        for(let value of fields)
                        {
                            row.insertCell().textContent = value ?? "";
                        }
                    }

                    count.textContent = employees.length + " employee(s)";
                }
                catch(error)
                {
                    count.textContent = "Search failed. Please try again.";
                }
            }
            else if(this.status == 401)
            {
                window.location.href = "AdminLogin.php";
            }
            else if(this.status != 0)
            {
                count.textContent = "Search failed. Please try again.";
            }
        }
    };

    xhttp.open(
        "GET",
        "../../Controller/AdminEmployeeController.php?ajax=1&search=" + encodeURIComponent(search) +
        "&department=" + encodeURIComponent(department) +
        "&position=" + encodeURIComponent(position),
        true
    );

    xhttp.send();
}

let searchTimer;

document.getElementById("search").addEventListener("input", function()
{
    clearTimeout(searchTimer);
    searchTimer = setTimeout(searchEmployees, 250);
});

document.getElementById("department").addEventListener("change", searchEmployees);
document.getElementById("position").addEventListener("change", searchEmployees);

document.getElementById("employeeFilterForm").addEventListener("submit", function(event)
{
    event.preventDefault();
    searchEmployees();
});

