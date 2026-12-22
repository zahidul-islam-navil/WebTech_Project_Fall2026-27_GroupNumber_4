<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "emsync";

    private $conn;


    public function __construct()
    {
        $this->conn = new mysqli(
            $this->host,
            $this->user,
            $this->pass,
            $this->dbname
        );

        if($this->conn->connect_error)
        {
            die("Database Connection Failed");
        }

        $this->conn->set_charset("utf8mb4");
    }


    public function __destruct()
    {
        if($this->conn)
        {
            $this->conn->close();
        }
    }


    // Registration and Login

    public function uniqueValueExists($Field, $Value)
    {
        if($Field != "UserName" && $Field != "NidNumber" && $Field != "WorkEmail")
        {
            return false;
        }

        $sql = "SELECT AdminID FROM admin WHERE " . $Field . " = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $Value);
        $stmt->execute();
        $stmt->store_result();

        $exists = $stmt->num_rows > 0;
        $stmt->close();

        return $exists;
    }


    public function createuser(
        $FullName,
        $UserName,
        $DOB,
        $Gender,
        $NidNumber,
        $WorkEmail,
        $MobileNumber,
        $Password,
        $SecurityQuestion,
        $SecurityAnswer
    )
    {
        $HashedPassword = password_hash($Password, PASSWORD_DEFAULT);
        $HashedSecurityAnswer = password_hash($SecurityAnswer, PASSWORD_DEFAULT);

        // AdminID is generated automatically by MySQL.
        $sql = "INSERT INTO admin
                (FullName, UserName, DOB, Gender, NidNumber, WorkEmail,
                 MobileNumber, Password, SecurityQuestion, SecurityAnswer)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "ssssssssss",
            $FullName,
            $UserName,
            $DOB,
            $Gender,
            $NidNumber,
            $WorkEmail,
            $MobileNumber,
            $HashedPassword,
            $SecurityQuestion,
            $HashedSecurityAnswer
        );

        try
        {
            $success = $stmt->execute();
        }
        catch(mysqli_sql_exception $e)
        {
            if($e->getCode() == 1062)
            {
                $success = false;
            }
            else
            {
                $stmt->close();
                throw $e;
            }
        }

        $stmt->close();

        return $success;
    }


    public function loginUser($UserName, $Password)
    {
        $sql = "SELECT AdminID, FullName, UserName, Password
                FROM admin WHERE UserName = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $UserName);
        $stmt->execute();

        $result = $stmt->get_result();
        $User = $result->fetch_assoc();

        $stmt->close();

        if($User && password_verify($Password, $User["Password"]))
        {
            unset($User["Password"]);
            return $User;
        }

        return null;
    }


    // Profile and Security

    public function getAdmin($AdminID)
    {
        $sql = "SELECT AdminID, FullName, UserName, DOB, Gender,
                       NidNumber, WorkEmail, MobileNumber, SecurityQuestion
                FROM admin WHERE AdminID = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $AdminID);
        $stmt->execute();

        $result = $stmt->get_result();
        $Admin = $result->fetch_assoc();

        $stmt->close();

        return $Admin;
    }


    public function updateProfile($AdminID, $FullName, $DOB, $Gender, $WorkEmail, $MobileNumber)
    {
        $sql = "UPDATE admin
                SET FullName = ?, DOB = ?, Gender = ?,
                    WorkEmail = ?, MobileNumber = ?
                WHERE AdminID = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sssssi", $FullName, $DOB, $Gender, $WorkEmail, $MobileNumber, $AdminID);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function verifyAdminPassword($AdminID, $Password)
    {
        $sql = "SELECT Password FROM admin WHERE AdminID = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $AdminID);
        $stmt->execute();

        $result = $stmt->get_result();
        $Admin = $result->fetch_assoc();
        $stmt->close();

        return $Admin && password_verify($Password, $Admin["Password"]);
    }


    public function updatePassword($AdminID, $Password)
    {
        $HashedPassword = password_hash($Password, PASSWORD_DEFAULT);

        $sql = "UPDATE admin SET Password = ? WHERE AdminID = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("si", $HashedPassword, $AdminID);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    public function updateSecurityQuestion($AdminID, $SecurityQuestion, $SecurityAnswer)
    {
        $HashedAnswer = password_hash($SecurityAnswer, PASSWORD_DEFAULT);

        $sql = "UPDATE admin SET SecurityQuestion = ?, SecurityAnswer = ?
                WHERE AdminID = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $SecurityQuestion, $HashedAnswer, $AdminID);
        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }


    // Dashboard

    public function getDashboardCounts()
    {
        $sql = "SELECT
                    (SELECT COUNT(*) FROM employees) AS total_employees,
                    (SELECT COUNT(*) FROM dept_manager) AS total_managers,
                    (SELECT COUNT(*) FROM hr_manager) AS total_hr,
                    (SELECT COUNT(*) FROM manager_tasks) AS total_tasks,
                    (SELECT COUNT(*) FROM manager_tasks WHERE status = 'Pending') AS pending_tasks,
                    (SELECT COUNT(*) FROM manager_tasks WHERE status = 'Completed') AS completed_tasks,
                    (SELECT COUNT(*) FROM manager_tasks
                       WHERE status <> 'Completed' AND deadline < CURDATE()) AS overdue_tasks";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();

        $result = $stmt->get_result();
        $Counts = $result->fetch_assoc();
        $stmt->close();

        return $Counts;
    }


    public function getDepartmentTaskSummary()
    {
        $sql = "SELECT dm.dept AS department,
                       COUNT(mt.task_id) AS total,
                       SUM(CASE WHEN mt.status = 'Completed' THEN 1 ELSE 0 END) AS completed,
                       SUM(CASE WHEN mt.task_id IS NOT NULL AND mt.status <> 'Completed'
                                THEN 1 ELSE 0 END) AS open_tasks
                FROM dept_manager dm
                LEFT JOIN manager_tasks mt ON mt.d_id = dm.d_id
                GROUP BY dm.dept
                ORDER BY dm.dept";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $Summary = array();

        while($row = $result->fetch_assoc())
        {
            $Summary[] = $row;
        }

        $stmt->close();
        return $Summary;
    }


    public function getOverdueTasks()
    {
        $sql = "SELECT mt.task_id, mt.title, mt.deadline, dm.name AS manager_name
                FROM manager_tasks mt
                INNER JOIN dept_manager dm ON mt.d_id = dm.d_id
                WHERE mt.status <> 'Completed' AND mt.deadline < CURDATE()
                ORDER BY mt.deadline, mt.task_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $Tasks = array();

        while($row = $result->fetch_assoc())
        {
            $Tasks[] = $row;
        }

        $stmt->close();
        return $Tasks;
    }


    // Manager Tasks

    public function getManagers()
    {
        $sql = "SELECT d_id, name, dept FROM dept_manager ORDER BY dept, name";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $Managers = array();

        while($row = $result->fetch_assoc())
        {
            $Managers[] = $row;
        }

        $stmt->close();
        return $Managers;
    }


    public function getManagerTasks($Department, $Status, $Priority)
    {
        $sql = "SELECT mt.task_id, mt.admin_id, mt.d_id, mt.title,
                       mt.description, mt.priority, mt.deadline,
                       mt.status, mt.progress_report, mt.created_at,
                       dm.name AS manager_name, dm.dept AS department,
                       a.FullName AS admin_name
                FROM manager_tasks mt
                INNER JOIN dept_manager dm ON mt.d_id = dm.d_id
                INNER JOIN admin a ON mt.admin_id = a.AdminID
                WHERE (? = '' OR dm.dept = ?)
                  AND (? = '' OR mt.status = ?)
                  AND (? = '' OR mt.priority = ?)
                ORDER BY mt.deadline, mt.task_id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $Department, $Department, $Status, $Status, $Priority, $Priority);
        $stmt->execute();
        $result = $stmt->get_result();

        $Tasks = array();

        while($row = $result->fetch_assoc())
        {
            $Tasks[] = $row;
        }

        $stmt->close();
        return $Tasks;
    }


    public function getManagerTask($TaskID)
    {
        $sql = "SELECT task_id, admin_id, d_id, title, description, priority,
                       deadline, status, progress_report
                FROM manager_tasks WHERE task_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $TaskID);
        $stmt->execute();

        $result = $stmt->get_result();
        $Task = $result->fetch_assoc();
        $stmt->close();

        return $Task;
    }


    public function createManagerTask($AdminID, $ManagerID, $Title, $Description, $Priority, $Deadline)
    {
        $sql = "INSERT INTO manager_tasks
                (admin_id, d_id, title, description, priority, deadline)
                VALUES (?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iissss", $AdminID, $ManagerID, $Title, $Description, $Priority, $Deadline);
        $success = $stmt->execute();

        $stmt->close();
        return $success;
    }


    public function updateManagerTask($TaskID, $ManagerID, $Title, $Description, $Priority, $Deadline)
    {
        // Do not reassign a department task after work has started
        // or after employee subtasks have been created.
        $sql = "UPDATE manager_tasks
                SET d_id = ?, title = ?, description = ?, priority = ?,
                    deadline = ?
                WHERE task_id = ?
                AND (d_id = ? OR
                     (status = 'Pending' AND NOT EXISTS
                         (SELECT 1 FROM employee_tasks WHERE task_id = ?)))";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issssiii", $ManagerID, $Title, $Description, $Priority, $Deadline,
                         $TaskID, $ManagerID, $TaskID);
        $stmt->execute();
        $updated = $stmt->affected_rows > 0;

        $stmt->close();

        if(!$updated)
        {
            $Task = $this->getManagerTask($TaskID);
            $updated = $Task && (int)$Task["d_id"] == $ManagerID
                       && $Task["title"] === $Title
                       && $Task["description"] === $Description
                       && $Task["priority"] === $Priority
                       && $Task["deadline"] === $Deadline;
        }

        return $updated;
    }


    public function deleteManagerTask($TaskID)
    {
        $sql = "DELETE FROM manager_tasks WHERE task_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $TaskID);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;

        $stmt->close();
        return $deleted;
    }


    // Notices (Admin publishes directly; HR notices are read-only to Admin)

    public function getNotices()
    {
        $sql = "SELECT n.notice_id, n.admin_id, n.hr_id, n.title,
                       n.description, n.created_at,
                       COALESCE(a.FullName, h.name) AS publisher,
                       CASE WHEN n.admin_id IS NOT NULL THEN 'Admin'
                            ELSE 'HR Manager' END AS publisher_role
                FROM notices n
                LEFT JOIN admin a ON n.admin_id = a.AdminID
                LEFT JOIN hr_manager h ON n.hr_id = h.hr_id
                ORDER BY n.created_at DESC, n.notice_id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $Notices = array();

        while($row = $result->fetch_assoc())
        {
            $Notices[] = $row;
        }

        $stmt->close();
        return $Notices;
    }


    public function getAdminNotice($NoticeID, $AdminID)
    {
        $sql = "SELECT notice_id, title, description
                FROM notices WHERE notice_id = ? AND admin_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $NoticeID, $AdminID);
        $stmt->execute();

        $result = $stmt->get_result();
        $Notice = $result->fetch_assoc();
        $stmt->close();

        return $Notice;
    }


    public function createNotice($AdminID, $Title, $Description)
    {
        $sql = "INSERT INTO notices (admin_id, hr_id, title, description)
                VALUES (?, NULL, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("iss", $AdminID, $Title, $Description);
        $success = $stmt->execute();

        $stmt->close();
        return $success;
    }


    public function updateNotice($NoticeID, $AdminID, $Title, $Description)
    {
        $sql = "UPDATE notices SET title = ?, description = ?
                WHERE notice_id = ? AND admin_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $Title, $Description, $NoticeID, $AdminID);
        $success = $stmt->execute();

        $stmt->close();
        return $success;
    }


    public function deleteNotice($NoticeID, $AdminID)
    {
        $sql = "DELETE FROM notices WHERE notice_id = ? AND admin_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $NoticeID, $AdminID);
        $stmt->execute();

        $deleted = $stmt->affected_rows > 0;

        $stmt->close();
        return $deleted;
    }


    // Employee Directory

    public function getEmployeeDepartments()
    {
        $sql = "SELECT DISTINCT department FROM employees ORDER BY department";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $Departments = array();

        while($row = $result->fetch_assoc())
        {
            $Departments[] = $row["department"];
        }

        $stmt->close();
        return $Departments;
    }


    public function getEmployeePositions()
    {
        $sql = "SELECT DISTINCT position FROM employees ORDER BY position";

        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
        $result = $stmt->get_result();

        $Positions = array();

        while($row = $result->fetch_assoc())
        {
            $Positions[] = $row["position"];
        }

        $stmt->close();
        return $Positions;
    }


    public function getEmployees($Search, $Department, $Position)
    {
        $SearchTerm = "%" . $Search . "%";

        $sql = "SELECT employee_id, name, department, position, email, phone
                FROM employees
                WHERE (employee_id LIKE ? OR name LIKE ?)
                  AND (? = '' OR department = ?)
                  AND (? = '' OR position = ?)
                ORDER BY name, employee_id";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssssss", $SearchTerm, $SearchTerm, $Department, $Department, $Position, $Position);
        $stmt->execute();
        $result = $stmt->get_result();

        $Employees = array();

        while($row = $result->fetch_assoc())
        {
            $Employees[] = $row;
        }

        $stmt->close();
        return $Employees;
    }
}

?>
