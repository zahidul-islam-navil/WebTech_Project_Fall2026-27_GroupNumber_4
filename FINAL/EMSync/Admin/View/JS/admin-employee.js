function searchEmployees()
{
    let search = document.getElementById("search").value;
    let department = document.getElementById("department").value;
    let position = document.getElementById("position").value;
    let rows = document.getElementById("employeeRows");
    let count = document.getElementById("employeeCount");

    let xhttp = new XMLHttpRequest();

    xhttp.onreadystatechange = function()
    {
        if(this.readyState == 4)
        {
            // Ignore an older search result if the filters have changed.
            if(document.getElementById("search").value != search ||
               document.getElementById("department").value != department ||
               document.getElementById("position").value != position)
            {
                return;
            }

            if(this.status == 200)
            {
                let employees;

                try
                {
                    employees = JSON.parse(this.responseText);
                }
                catch(error)
                {
                    count.textContent = "Search failed. Please try again.";
                    return;
                }

                rows.textContent = "";

                if(employees.length == 0)
                {
                    let row = rows.insertRow();
                    let cell = row.insertCell();
                    cell.colSpan = 6;
                    cell.textContent = "No employees found.";
                }

                for(let i = 0; i < employees.length; i++)
                {
                    let employee = employees[i];
                    let row = rows.insertRow();

                    row.insertCell().textContent = employee.employee_id;
                    row.insertCell().textContent = employee.name;
                    row.insertCell().textContent = employee.department;
                    row.insertCell().textContent = employee.position;
                    row.insertCell().textContent = employee.email;
                    row.insertCell().textContent = employee.phone;
                }

                count.textContent = employees.length + " employee(s)";
            }
            else if(this.status == 401)
            {
                window.location.href = "AdminLogin.php";
            }
            else
            {
                count.textContent = "Search failed. Please try again.";
            }
        }
    };

    xhttp.open("GET", "../../Controller/AdminEmployeeController.php?ajax=1&search=" +
               encodeURIComponent(search) + "&department=" + encodeURIComponent(department) +
               "&position=" + encodeURIComponent(position), true);
    xhttp.send();
}
