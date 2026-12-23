<?php
include "../../Controller/TaskController.php";
?>
<!DOCTYPE html>
<html lang="en-us">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Tasks</title>
    <link rel="stylesheet" href="../Design/emp_main.css">
    <script src="../JS/emp_main.js" defer></script>
</head>
<body>

    <header class="page-header">
        <div class="logo">
            <img src="../Images/ems-logo.jpg" height="60" width="60">
            <h3>EMSync</h3>
        </div>
        <a href="../../Controller/LogoutController.php" class="logout-button">Logout</a>
    </header>

    <nav class="page-nav">
        <div class="nav-item">
            <a href="emp_dashboard.php">Dashboard</a>
            <a href="emp_attendance.php">Attendance</a>
            <a href="emp_leave.php">Leave</a>
            <a href="emp_tasks.php" class="active">Tasks</a>    
            <a href="emp_notices.php">Notices</a>
            <a href="emp_profile.php">My Profile</a>
        </div>
    </nav>

    <main>
        <h2>Assigned Tasks</h2>
        <p class="success-message"><?php echo $Success; ?></p>
        <p class="error-message"><?php echo $Error; ?></p>

        <table>
            <thead>
                <tr>
                    <th>Task</th>
                    <th>Deadline</th>
                    <th>Current Status</th>
                    <th>Change Status</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                while($row = $Tasks->fetch_assoc())
                {
                ?>
                    <tr>
                        <td><?php echo htmlspecialchars($row["title"]); ?></td>
                        <td><?php echo $row["deadline"]; ?></td>
                        <td><?php echo $row["status"]; ?></td>
            
                        <td>
                            <form method="POST" action="" id="taskForm<?php echo $row["subtask_id"]; ?>">
            
                                <input type="hidden" name="subtaskId"
                                       value="<?php echo $row["subtask_id"]; ?>">
            
                                <select name="status">
                                    <option value="Pending">Pending</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Completed">Completed</option>
                                </select>
            
                            </form>
                        </td>
            
                        <td>
                            <button type="submit"
                                    form="taskForm<?php echo $row["subtask_id"]; ?>">
                                Update
                            </button>
                        </td>
                    </tr>
                <?php
                }
                ?>
            </tbody>
        </table>
    </main>

</body>
</html>