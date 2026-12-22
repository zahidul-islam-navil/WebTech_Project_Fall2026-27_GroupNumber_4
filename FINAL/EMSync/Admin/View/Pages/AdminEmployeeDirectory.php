<?php
require_once "../../Controller/AdminEmployeeController.php";

$PageTitle = "Employee Directory";
$ActivePage = "employees";

include "AdminHeader.php";
?>

                <fieldset>
                    <legend>Search Employees</legend>
                    <form method="get" action="AdminEmployeeDirectory.php" id="employeeFilterForm">
                        <table class="form-table">
                            <tr>
                                <td><label for="search">Employee Name or ID:</label></td>
                                <td><input type="text" name="search" id="search" value="<?php echo adminEscape($Search); ?>" placeholder="Search employees" maxlength="100"></td>
                            </tr>
                            <tr>
                                <td><label for="department">Department:</label></td>
                                <td>
                                    <select name="department" id="department">
                                        <option value="">All Departments</option>
                                        <?php foreach($Departments as $Item) { ?>
                                            <option value="<?php echo adminEscape($Item); ?>" <?php if($Department == $Item) echo "selected"; ?>><?php echo adminEscape($Item); ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td><label for="position">Position:</label></td>
                                <td>
                                    <select name="position" id="position">
                                        <option value="">All Positions</option>
                                        <?php foreach($Positions as $Item) { ?>
                                            <option value="<?php echo adminEscape($Item); ?>" <?php if($Position == $Item) echo "selected"; ?>><?php echo adminEscape($Item); ?></option>
                                        <?php } ?>
                                    </select>
                                </td>
                            </tr>
                        </table>
                        <div class="form-buttons">
                            <input type="submit" value="Search">
                            <a href="AdminEmployeeDirectory.php" class="btn-primary">Clear Filters</a>
                        </div>
                    </form>
                </fieldset>

                <div class="table-card">
                    <div class="table-toolbar">
                        <strong>Employee Records</strong>
                        <span id="employeeCount" aria-live="polite"><?php echo count($EmployeeList); ?> employee(s)</span>
                    </div>
                    <table class="data-table">
                        <thead>
                            <tr><th>Employee ID</th><th>Full Name</th><th>Department</th><th>Position</th><th>Email</th><th>Phone</th></tr>
                        </thead>
                        <tbody id="employeeRows">
                            <?php if(empty($EmployeeList)) { ?>
                                <tr><td colspan="6">No employees found.</td></tr>
                            <?php } ?>
                            <?php foreach($EmployeeList as $Employee) { ?>
                                <tr>
                                    <td><?php echo adminEscape($Employee["employee_id"]); ?></td>
                                    <td><?php echo adminEscape($Employee["name"]); ?></td>
                                    <td><?php echo adminEscape($Employee["department"]); ?></td>
                                    <td><?php echo adminEscape($Employee["position"]); ?></td>
                                    <td><?php echo adminEscape($Employee["email"]); ?></td>
                                    <td><?php echo adminEscape($Employee["phone"]); ?></td>
                                </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>

                <script src="../JS/admin-employee.js"></script>

<?php include "AdminFooter.php"; ?>

