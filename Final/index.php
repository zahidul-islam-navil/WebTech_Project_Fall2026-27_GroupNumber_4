<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>EMSync - Home</title>
    <link rel="stylesheet" href="../Final/Admin/View/Design/common.css">
    <link rel="icon" href="../Final/Admin/View/Images/ems-logo.jpg">
</head>
<body>
    <main class="home-main">

        <div class="home-heading">
            <img src="../Final/Admin/View/Images/ems-logo.jpg" class="main-logo">
            <h1>Employee Management System</h1>
        </div>

        <div class="portal-box">
            <img src="../Images/admin.png" class="role-icon">
            <h2>Admin</h2>
            <a href = "Admin/View/Pages/AdminRegistration.php" id="admin-portal-button" class="portal-button">Portal</a>
        </div>

        <div class="portal-box">
            <img src="../Images/hr-manager.png" class="role-icon">
            <h2>HR Manager</h2>
            <a href="HRManager/View/Pages/HRManagerRegistration.php" id="hr-portal-button" class="portal-button">Portal</a>
        </div>

        <div class="portal-box">
            <img src="../Images/manager.png" class="role-icon">
            <h2>Department Manager</h2>
            <a href="DeptManager/View/Pages/DeptManagerRegistration.php" id="dept-portal-button" class="portal-button">Portal</a>
        </div>

        <div class="portal-box">
            <img src="../Images/employee.png" class="role-icon">
            <h2>Employee</h2>
            <a href="Employee/View/Pages/EmployeeRegistration.php" id="emp-portal-button" class="portal-button">Portal</a>
        </div>

    </main>

    <footer>EMSync &copy; 2026</footer>
</body>
</html>