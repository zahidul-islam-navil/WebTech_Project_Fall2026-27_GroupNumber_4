<?php
include "../../../Controller/HR/RecruitmentController.php";
?>
<!DOCTYPE html>
<html lang="en-US">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Recruitment Management - EMSync</title>
        <link rel="stylesheet" href="../../Design/hr_css/hr_portal.css">
<link rel="stylesheet" href="../../Design/hr_css/hr_main.css">
    <script src="../../JS/hr_js/hr_main.js" defer></script>
    </head>
    <body class="employee_page">

        <nav class="dashboard_nav">
           <div class="dashboard_logo">
    <img src="../../Images/ems-logo.jpg" alt="EMSync Logo">
</div>
            <div class="dashboard_links">
                <a href="hr_dashboard.php">Dashboard</a>
                <a href="hr_employee.php">Employees</a>
                <a href="hr_notice.php">Notices</a>
                <a href="hr_leave.php">Leave</a>
                <a href="hr_attendance.php">Attendance</a>
                  
                <a href="hr_recruitment.php" class="active">Recruitment</a>
               
            </div>
            <div class="dashboard_logout">
                <a href="hr_login.php">Logout</a>
            </div>
        </nav>

        <main class="employee_main">
            <fieldset class="employee_fieldset">
                <h2>Recruitment Management</h2>

                <form method="post" action="">
                    <div class="employee_table">

                        <table>
                            <thead>

                                <tr>
                                    <th>Name</th>
                                    <th>Applied Post</th>
                                    <th>Application Status</th>
                                </tr>
                            </thead>
                            <tbody>

                                <tr>
                                    <td>Tanvir Ahmed</td>
                                    <td>Web Developer</td>
                                    <td>
                                        <select id="candidate1" name="candidate1">
                                            <option value="Interview" <?php if($Candidate1 == "Interview") echo "selected"; ?>>Interview</option>
                                            <option value="Shortlisted" <?php if($Candidate1 == "Shortlisted") echo "selected"; ?>>Shortlisted</option>
                                            <option value="Hired" <?php if($Candidate1 == "Hired") echo "selected"; ?>>Hired</option>
                                            <option value="Rejected" <?php if($Candidate1 == "Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Candidate1Error; ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Kamal Naser</td>
                                    <td>UI Designer</td>
                                    <td>
                                        <select id="candidate2" name="candidate2">
                                            <option value="Interview" <?php if($Candidate2 == "Interview") echo "selected"; ?>>Interview</option>
                                            <option value="Shortlisted" <?php if($Candidate2 == "Shortlisted") echo "selected"; ?>>Shortlisted</option>
                                            <option value="Hired" <?php if($Candidate2 == "Hired") echo "selected"; ?>>Hired</option>
                                            <option value="Rejected" <?php if($Candidate2 == "Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Candidate2Error; ?>
                                        </span>
                                    </td>
                                </tr>

                                <tr>
                                    <td>Jamshed Mojumder</td>
                                    <td>Software Engineer</td>
                                    <td>
                                        <select id="candidate3" name="candidate3">
                                            <option value="Interview" <?php if($Candidate3 == "Interview") echo "selected"; ?>>Interview</option>
                                            <option value="Shortlisted" <?php if($Candidate3 == "Shortlisted") echo "selected"; ?>>Shortlisted</option>
                                            <option value="Hired" <?php if($Candidate3 == "Hired") echo "selected"; ?>>Hired</option>
                                            <option value="Rejected" <?php if($Candidate3 == "Rejected") echo "selected"; ?>>Rejected</option>
                                        </select>
                                        <span class="error">
                                            <?php echo $Candidate3Error; ?>
                                        </span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="form_btn">
                        	"<button type=""submit"">Update</button>"
                    </div>
                    <p class="success"><?php echo $Message; ?></p>
                </form>
            </fieldset>
        </main>

        <footer>
            EMSync &copy; 2026
        </footer>
    </body>
</html>
