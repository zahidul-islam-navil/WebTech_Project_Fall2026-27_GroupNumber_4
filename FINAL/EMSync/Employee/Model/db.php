<?php
class Database{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "emsync";

    private $conn;
    public function __construct()
    {
       $this->conn = new mysqli($this->host, $this->user, $this->pass, $this->dbname);
       if($this->conn->connect_error)
        {
            die("database connection failed" .$this->conn->connect_error);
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
    public function userExist($employee_id, $email)
    {
        $sql = "SELECT e_id FROM employees WHERE employee_id = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $employee_id, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }
    public function emailExist($EmployeeId, $Email)
    {
        $sql = "SELECT e_id FROM employees
                WHERE email = ? AND employee_id != ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $Email, $EmployeeId);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows() > 0;

        $stmt->close();
        return $exist;
    }

    public function createuser($employee_id, $name, $email, $phone,
                               $emergency_contact, $department, $position,
                               $gender, $dob, $blood_group, $address,
                               $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);
    
        $sql = "INSERT INTO employees
                (employee_id, name, email, phone, emergency_contact,
                 department, position, gender, dob, blood_group,
                 address, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";
    
        $stmt = $this->conn->prepare($sql);
    
        $stmt->bind_param("ssssssssssss",
                          $employee_id, $name, $email, $phone,
                          $emergency_contact, $department, $position,
                          $gender, $dob, $blood_group, $address,
                          $hashpassword);
    
        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function updateContact($EmployeeId, $Email, $Phone,
                                  $Emergency, $Address)
    {
        $sql = "UPDATE employees SET
                email = ?,
                phone = ?,
                emergency_contact = ?,
                address = ?
                WHERE employee_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssss", $Email, $Phone,
                          $Emergency, $Address, $EmployeeId);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }    

    public function loginUser($EmployeeId, $Password)
    {
        $sql = "SELECT e_id, name, employee_id, password FROM employees WHERE employee_id = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s",$EmployeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();
        if($user && password_verify($Password, $user["password"]))
            {
                return $user;
            }
        return null;
    }

    public function changePassword($EmployeeId, $NewPassword)
    {
        $hashpassword = password_hash($NewPassword, PASSWORD_DEFAULT);
    
        $sql = "UPDATE employees SET password = ? WHERE employee_id = ?";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $hashpassword, $EmployeeId);
    
        $success = $stmt->execute();
        $stmt->close();
    
        return $success;
    }

    public function getEmployee($EmployeeId)
    {
        $sql = "SELECT e_id, name, employee_id, department, position,
                       gender, dob, blood_group, email, phone,
                       emergency_contact, address
                FROM employees WHERE employee_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $EmployeeId);
        $stmt->execute();
        $result = $stmt->get_result();
        $user = $result->fetch_assoc();
        $stmt->close();

        return $user;
    }
    
    public function deleteEmployee($EmployeeId)
    {
        $sql = "DELETE FROM employees WHERE employee_id = ?";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("s", $EmployeeId);
        $success = $stmt->execute();
        $stmt->close();
    
        return $success;
    }

    public function checkIn($EId)
    {
        $sql = "INSERT INTO attendance
                (e_id, attendance_date, check_in, status)
                VALUES (?, CURDATE(), CURTIME(), 'Present')";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $success = $stmt->execute();
        $stmt->close();
    
        return $success;
    }

    public function checkOut($EId)
    {
        $sql = "UPDATE attendance
                SET check_out = CURTIME()
                WHERE e_id = ? AND attendance_date = CURDATE()
                AND check_in IS NOT NULL AND check_out IS NULL";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $stmt->execute();
        $success = $stmt->affected_rows > 0;
        $stmt->close();

        return $success;
    }

    public function getTodayAttendance($EId)
    {
        $sql = "SELECT * FROM attendance
                WHERE e_id = ? AND attendance_date = CURDATE()";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $stmt->execute();

        $result = $stmt->get_result();
        $row = $result->fetch_assoc();

        $stmt->close();

        return $row;
    }

    public function getAttendanceHistory($EId)
    {
        $sql = "SELECT * FROM attendance
                WHERE e_id = ?
                ORDER BY attendance_date DESC";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $stmt->execute();
    
        $result = $stmt->get_result();
        $stmt->close();
    
        return $result;
    }

    public function applyLeave($EId, $LeaveType, $StartDate, $EndDate, $Reason)
    {
        $sql = "INSERT INTO leave_requests
                (e_id, leave_type, start_date, end_date, reason)
                VALUES (?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("issss", $EId, $LeaveType,
                          $StartDate, $EndDate, $Reason);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
    
    public function getLeaveHistory($EId)
    {
        $sql = "SELECT * FROM leave_requests
                WHERE e_id = ?
                ORDER BY created_at DESC";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $stmt->execute();
    
        $result = $stmt->get_result();
        $stmt->close();
    
        return $result;
    }

    public function getEmployeeTasks($EId)
    {
        $sql = "SELECT subtask_id, title, deadline, status
                FROM employee_tasks WHERE e_id = ?
                ORDER BY deadline ASC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $stmt->execute();

        $result = $stmt->get_result();
        $stmt->close();

        return $result;
    }

    public function updateTaskStatus($EId, $SubtaskId, $Status)
    {
        $sql = "UPDATE employee_tasks
                SET status = ?
                WHERE subtask_id = ? AND e_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("sii", $Status, $SubtaskId, $EId);

        $success = $stmt->execute();
        $stmt->close();

        return $success;
    }
    public function getNotices()
    {
        $sql = "SELECT title, description, created_at
                FROM notices
                ORDER BY created_at DESC";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->execute();
    
        $result = $stmt->get_result();
        $stmt->close();
    
        return $result;
    }
    public function getPendingLeaveCount($EId)
    {
        $sql = "SELECT COUNT(*) AS total
                FROM leave_requests
                WHERE e_id = ? AND status = 'Pending'";
    
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $EId);
        $stmt->execute();
    
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
    
        $stmt->close();
    
        return $row["total"];
    }
}
?>