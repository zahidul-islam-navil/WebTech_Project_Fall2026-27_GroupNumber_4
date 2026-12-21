function calculateSalary() {

    let name = document.getElementById("payName").value.trim();
    let id = document.getElementById("payId").value.trim();

    let basic = parseFloat(document.getElementById("basic").value);
    let allowance = parseFloat(document.getElementById("allowance").value);
    let deduction = parseFloat(document.getElementById("deduction").value);
    let tax = parseFloat(document.getElementById("tax").value);

    document.getElementById("salaryError").textContent = "";

    if (name === "" || id === "" ||
        isNaN(basic) || isNaN(allowance) ||
        isNaN(deduction) || isNaN(tax)) {

        document.getElementById("salaryError").textContent =
            "Please fill in all fields.";

        return false;
    }

    if (basic < 0 || allowance < 0 ||
        deduction < 0 || tax < 0) {

        document.getElementById("salaryError").textContent =
            "Salary values cannot be negative.";

        return false;
    }

    let net = basic + allowance - deduction - tax;

    if (net < 0) {
        document.getElementById("salaryError").textContent =
            "Deductions and tax exceed total salary.";

        return false;
    }

    document.getElementById("netSalary").textContent =
         net.toFixed(2)+ "Tk" ;

    return false;
}

function clearSalary() {

    document.getElementById("netSalary").textContent = "0.00 Tk";
    document.getElementById("salaryError").textContent = "";

}

function updateRecruitment() {

    document.getElementById("recruitmentMessage").textContent =
        "Successfully Updated!";

}