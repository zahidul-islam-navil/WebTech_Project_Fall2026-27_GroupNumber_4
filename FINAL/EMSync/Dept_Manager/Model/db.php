<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "emsync";

    private $conn;


    // Connect to the database
    public function __construct()
    {
        try
        {
            $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
            $this->conn->set_charset("utf8mb4");
        }
        catch (mysqli_sql_exception $e)
        {
            // Keep the details in the server log, not on the user's screen
            error_log("Database connection failed: " . $e->getMessage());
            die("Database connection failed. Please try again later.");
        }
    }


    // Close the database connection
    public function __destruct()
    {
        if ($this->conn)
        {
            $this->conn->close();
        }
    }


    // Check whether the username or email already exists
    public function userExist($username, $email)
    {
        $sql = "SELECT d_id FROM dept_manager WHERE username = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows > 0;

        $stmt->close();

        return $exist;
    }

    public function usernameExists($username)
    {
        $sql = "SELECT d_id FROM dept_manager WHERE username = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;

        $stmt->close();

        return $exists;
    }


    // Insert a new user
    public function createuser($name, $email, $phone, $gender, $dept, $username, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO dept_manager
                (name, email, phone, gender, dept, username, password)
                VALUES (?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssssss",
            $name,
            $email,
            $phone,
            $gender,
            $dept,
            $username,
            $hashpassword
        );

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function deleteEmployee($UserName)
    {
        $sql = "DELETE FROM dept_manager WHERE username = ?";
    
        try
        {
            $stmt = $this->conn->prepare($sql);
            $stmt->bind_param("s", $UserName);
            $success = $stmt->execute();
            $stmt->close();
        }
        catch (mysqli_sql_exception $e)
        {
            // Fails when tasks or hiring requests still refer to this manager
            error_log("Manager deletion failed: " . $e->getMessage());
            return false;
        }
    
        return $success;
    }

    // Check the username and password
    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT d_id, name, username, dept, password
                FROM dept_manager
                WHERE username = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        if ($user && password_verify($Password, $user["password"]))
        {
            return $user;
        }

        return null;
    }

    // Get profile information for the logged-in user
    public function getUserById($userId)
    {
        $sql = "SELECT d_id, name, email, phone, gender, dept, username, password
                FROM dept_manager
                WHERE d_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $userId);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }


    // Update the user's department
    public function updateDepartment($userId, $newDept)
    {
        $sql = "UPDATE dept_manager SET dept = ? WHERE d_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $newDept, $userId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }


    // Update the user's password
    public function updatePassword($userId, $newPassword)
    {
        $hashpassword = password_hash($newPassword, PASSWORD_DEFAULT);

        $sql = "UPDATE dept_manager SET password = ? WHERE d_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $hashpassword, $userId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    

    public function getDashboardManager($managerId)
    {
        $sql = "SELECT d_id, name, username, dept FROM dept_manager WHERE d_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $managerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $manager = $result->fetch_assoc();
        $stmt->close();
        return $manager;
    }

    public function countDepartmentEmployees($dept)
    {
        $sql = "SELECT COUNT(*) AS total FROM employees WHERE department = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $dept);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int) $row["total"];
    }

    public function countPresentEmployees($dept)
    {
        $sql = "SELECT COUNT(*) AS total FROM attendance
                INNER JOIN employees ON attendance.e_id = employees.e_id
                WHERE employees.department = ? AND attendance.attendance_date = CURDATE()
                AND attendance.status = 'Present'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $dept);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int) $row["total"];
    }

    public function countManagerTasks($managerId)
    {
        $sql = "SELECT COUNT(*) AS total FROM manager_tasks WHERE d_id = ?
                AND status IN ('Pending', 'Accepted', 'In Progress')";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $managerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int) $row["total"];
    }

    public function countPendingLeaves($dept)
    {
        $sql = "SELECT COUNT(*) AS total FROM leave_requests
                INNER JOIN employees ON leave_requests.e_id = employees.e_id
                WHERE employees.department = ? AND leave_requests.status = 'Pending'";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $dept);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int) $row["total"];
    }

    public function countNotices()
    {
        $sql = "SELECT COUNT(*) AS total FROM notices";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return (int) $row["total"];
    }

    public function getDashboardNotices()
    {
        $sql = "SELECT title, description FROM notices ORDER BY created_at DESC, notice_id DESC LIMIT 5";
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();
        $noticeList = array();
        while ($row = $result->fetch_assoc())
        {
            $noticeList[] = $row;
        }
        $stmt->close();
        return $noticeList;
    }

    // Get all employees in the department and today's attendance
    public function getAttendanceByDept($dept)
    {
        $sql = "SELECT employees.employee_id,
                    employees.name AS employee_name,
                    employees.position AS designation,
                    COALESCE(attendance.status, 'Not recorded') AS status
                FROM employees
                LEFT JOIN attendance
                    ON employees.e_id = attendance.e_id
                    AND attendance.attendance_date = CURDATE()
                WHERE employees.department = ?
                ORDER BY employees.name";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $dept);
        $stmt->execute();

        $result = $stmt->get_result();
        $attendanceList = array();

        while ($row = $result->fetch_assoc())
        {
            $attendanceList[] = $row;
        }

        $stmt->close();

        return $attendanceList;
    }


    // Get leave requests for the department
    public function getLeaveRequestsByDept($dept)
    {
        $sql = "SELECT leave_requests.leave_id,
                    employees.name AS employee_name,
                    leave_requests.leave_type,
                    leave_requests.start_date,
                    leave_requests.end_date,
                    leave_requests.reason,
                    leave_requests.status
                FROM leave_requests
                INNER JOIN employees
                    ON leave_requests.e_id = employees.e_id
                WHERE employees.department = ?
                ORDER BY leave_requests.created_at DESC,
                        leave_requests.leave_id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $dept);
        $stmt->execute();

        $result = $stmt->get_result();
        $leaveList = array();

        while ($row = $result->fetch_assoc())
        {
            $leaveList[] = $row;
        }

        $stmt->close();

        return $leaveList;
    }


    // Approve or reject a pending leave request
    public function updateLeaveStatus($leaveId, $decision, $dept)
    {
        if (!in_array($decision, array("Approved", "Rejected"), true))
        {
            return false;
        }

        $sql = "UPDATE leave_requests
                INNER JOIN employees
                    ON leave_requests.e_id = employees.e_id
                SET leave_requests.status = ?
                WHERE leave_requests.leave_id = ?
                AND employees.department = ?
                AND leave_requests.status = 'Pending'";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sis", $decision, $leaveId, $dept);
        $stmt->execute();

        $updated = $stmt->affected_rows > 0;

        $stmt->close();

        return $updated;
    }

    // Get tasks assigned to the manager
    public function getManagerTasks($managerId)
    {
        $sql = "SELECT task_id AS id, title, priority, deadline AS due_date, status
                FROM manager_tasks WHERE d_id = ? ORDER BY deadline ASC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $managerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $taskList = array();
        while ($row = $result->fetch_assoc()) { $taskList[] = $row; }
        $stmt->close();
        return $taskList;
    }

    // Update the status of a task that belongs to this manager
    public function updateManagerTaskStatus($taskId, $status, $managerId)
    {
        $sql = "UPDATE manager_tasks SET status = ? WHERE task_id = ? AND d_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $status, $taskId, $managerId);
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    // Get employees in the department
    public function getDepartmentMembers($dept)
    {
        $sql = "SELECT e_id AS id, name, position AS designation
                FROM employees WHERE department = ? ORDER BY name";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $dept);
        $stmt->execute();
        $result = $stmt->get_result();
        $memberList = array();
        while ($row = $result->fetch_assoc()) { $memberList[] = $row; }
        $stmt->close();
        return $memberList;
    }

    // Save a sub-task for the manager's task and department
    public function assignEmployeeTask($taskId, $employeeId, $title, $description, $deadline, $managerId)
    {
        $sql = "INSERT INTO employee_tasks (task_id, e_id, title, description, deadline)
                SELECT manager_tasks.task_id, employees.e_id, ?, ?, ?
                FROM manager_tasks
                INNER JOIN dept_manager ON manager_tasks.d_id = dept_manager.d_id
                INNER JOIN employees ON employees.department = dept_manager.dept
                WHERE manager_tasks.task_id = ? AND employees.e_id = ? AND dept_manager.d_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssiii", $title, $description, $deadline, $taskId, $employeeId, $managerId);
        $stmt->execute();
        $saved = $stmt->affected_rows > 0;
        $stmt->close();
        return $saved;
    }

    // Get sub-task status for the manager
    public function getTaskProgress($managerId)
    {
        $sql = "SELECT employee_tasks.subtask_id AS id, employee_tasks.title,
                    employees.name AS assignee, employee_tasks.status
                FROM employee_tasks
                INNER JOIN manager_tasks ON employee_tasks.task_id = manager_tasks.task_id
                INNER JOIN employees ON employee_tasks.e_id = employees.e_id
                WHERE manager_tasks.d_id = ?
                ORDER BY employee_tasks.assigned_at DESC, employee_tasks.subtask_id DESC";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $managerId);
        $stmt->execute();
        $result = $stmt->get_result();
        $progressList = array();
        while ($row = $result->fetch_assoc()) { $progressList[] = $row; }
        $stmt->close();
        return $progressList;
    }

    // Send a hiring or transfer request to the department's HR manager
    public function createHRRequest($managerId, $requestType, $role, $description)
    {
        if (!in_array($requestType, array("New Hire", "Transfer"), true))
        {
            return false;
        }

        // Each request has one hr_id. Select the matching HR manager with the
        // lowest ID when the department has more than one HR manager.
        $sql = "INSERT INTO hiring_requests (d_id, hr_id, request_type, designation, description)
                SELECT dm.d_id, MIN(hr.hr_id), ?, ?, ?
                FROM dept_manager dm
                INNER JOIN hr_manager hr ON hr.department = dm.dept
                WHERE dm.d_id = ?
                GROUP BY dm.d_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssi", $requestType, $role, $description, $managerId);
        $stmt->execute();
        $saved = $stmt->affected_rows === 1;
        $stmt->close();
        return $saved;
    }


    // Get notices and their publishers
    public function getNotices()
    {
        $sql = "SELECT notices.created_at AS notice_date,
                    notices.title AS subject,
                    notices.attachment AS document,
                    COALESCE(admin.FullName, hr_manager.name, 'Unknown') AS publisher
                FROM notices
                LEFT JOIN admin
                    ON notices.admin_id = admin.AdminID
                LEFT JOIN hr_manager
                    ON notices.hr_id = hr_manager.hr_id
                ORDER BY notices.created_at DESC, notices.notice_id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result();
        $noticeList = array();

        while ($row = $result->fetch_assoc())
        {
            $noticeList[] = $row;
        }

        $stmt->close();

        return $noticeList;
    }

}

?>