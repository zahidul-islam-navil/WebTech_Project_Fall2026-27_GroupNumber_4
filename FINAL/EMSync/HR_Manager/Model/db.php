<?php

class Database
{
    public function hrIdExists($hrManagerId)
{
    $sql = "SELECT hr_id FROM hr_manager
            WHERE hr_manager_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $hrManagerId);
    $stmt->execute();
    $stmt->store_result();

    $exists = $stmt->num_rows() > 0;

    $stmt->close();

    return $exists;
}
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "emsync";

    private $conn;

    public function __construct()
    {
        $this->conn = new mysqli($this->host, $this->user,
                                 $this->pass, $this->dbname);

        if($this->conn->connect_error)
        {
            die("Database connection failed" . $this->conn->connect_error);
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
        $sql = "SELECT hr_id FROM hr_manager
        WHERE hr_manager_id = ? OR email = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $employee_id, $email);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows() > 0;

        $stmt->close();

        return $exist;
    }

  public function createuser($employee_id, $name, $email, $phone,
                           $emergency_contact, $department,
                           $gender, $dob, $blood_group, $address,
                           $password)
{
    $hashpassword = password_hash($password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO hr_manager
            (hr_manager_id, name, email, phone, emergency_contact,
             department, gender, dob, blood_group,
             address, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("sssssssssss",
                      $employee_id, $name, $email, $phone,
                      $emergency_contact, $department,
                      $gender, $dob, $blood_group, $address,
                      $hashpassword);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}

    public function loginUser($EmployeeId, $Password)
    {
      $sql = "SELECT hr_id AS id, name,
        hr_manager_id AS employee_id, password
        FROM hr_manager WHERE hr_manager_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $EmployeeId);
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

    public function getEmployee($EmployeeId)
    {
        $sql = "SELECT name, hr_manager_id AS employee_id,
               department, gender, dob, blood_group,
               email, phone, emergency_contact, address
        FROM hr_manager WHERE hr_manager_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $EmployeeId);
        $stmt->execute();

        $result = $stmt->get_result();
        $user = $result->fetch_assoc();

        $stmt->close();

        return $user;
    }

    public function emailExist($EmployeeId, $Email)
    {
       $sql = "SELECT hr_id FROM hr_manager
        WHERE email = ? AND hr_manager_id != ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $Email, $EmployeeId);
        $stmt->execute();
        $stmt->store_result();

        $exist = $stmt->num_rows() > 0;

        $stmt->close();

        return $exist;
    }

    public function updateContact($EmployeeId, $Email, $Phone,
                                  $Emergency, $Address)
    {
        $sql = "UPDATE hr_manager SET
        email = ?,
        phone = ?,
        emergency_contact = ?,
        address = ?
        WHERE hr_manager_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssss", $Email, $Phone,
                          $Emergency, $Address, $EmployeeId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function changePassword($EmployeeId, $NewPassword)
    {
        $hashpassword = password_hash($NewPassword, PASSWORD_DEFAULT);
$sql = "UPDATE hr_manager SET password = ?
        WHERE hr_manager_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $hashpassword, $EmployeeId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }

    public function deleteEmployee($EmployeeId)
    {
        $sql = "DELETE FROM hr_manager WHERE hr_manager_id = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("s", $EmployeeId);

        $success = $stmt->execute();

        $stmt->close();

        return $success;
    }
    public function getAllEmployees()
{
    $sql = "SELECT employee_id, name, department, position
            FROM employees";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();

$stmt->close();

return $result;
}
public function createNotice($HrId, $Title, $Description)
{
    $sql = "INSERT INTO notices
            (hr_id, title, description)
            VALUES (?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("iss", $HrId, $Title, $Description);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
public function getNotices()
{
    $sql = "SELECT notice_id, hr_id, title, description, created_at
            FROM notices
            ORDER BY created_at DESC, notice_id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();

    $stmt->close();

    return $result;
}
public function getNoticeById($NoticeId, $HrId)
{
    $sql = "SELECT * FROM notices
            WHERE notice_id = ? AND hr_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ii", $NoticeId, $HrId);
    $stmt->execute();

    $result = $stmt->get_result();
    $notice = $result->fetch_assoc();

    $stmt->close();

    return $notice;
}
public function updateNotice($NoticeId, $HrId, $Title, $Description)
{
    $sql = "UPDATE notices
            SET title = ?, description = ?
            WHERE notice_id = ? AND hr_id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ssii",
                      $Title,
                      $Description,
                      $NoticeId,
                      $HrId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
public function deleteNotice($NoticeId, $HrId)
{
    $sql = "DELETE FROM notices
            WHERE notice_id = ? AND hr_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ii", $NoticeId, $HrId);

    $stmt->execute();

    $success = $stmt->affected_rows > 0;

    $stmt->close();

    return $success;
}
public function getAttendance($Date)
{
    $sql = "SELECT employees.e_id,
                   employees.employee_id,
                   employees.name,
                   employees.department,
                   attendance.attendance_id,
                   attendance.status,
                   attendance.check_in,
                   attendance.check_out
            FROM employees
            LEFT JOIN attendance
            ON employees.e_id = attendance.e_id
            AND attendance.attendance_date = ?
            ORDER BY employees.name";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $Date);
    $stmt->execute();

    $result = $stmt->get_result();
    $stmt->close();

    return $result;
}
public function attendanceExists($EId, $Date)
{
    $sql = "SELECT attendance_id FROM attendance
            WHERE e_id = ? AND attendance_date = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("is", $EId, $Date);
    $stmt->execute();
    $stmt->store_result();

    $exist = $stmt->num_rows() > 0;

    $stmt->close();

    return $exist;
}

public function createAttendance($EId, $HrId, $Date, $Status)
{
  $sql = "INSERT INTO attendance
        (e_id, hr_id, attendance_date, status)
        SELECT ?, ?, ?, ?
        WHERE ? <= CURDATE()";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("iisss", $EId, $HrId, $Date,
                      $Status, $Date);

    $stmt->execute();

    $success = $stmt->affected_rows > 0;

    $stmt->close();

    return $success;
}

public function updateAttendance($EId, $HrId, $Date, $Status)
{
    $sql = "UPDATE attendance
            SET hr_id = ?, status = ?
            WHERE e_id = ? AND attendance_date = ?
            AND attendance_date <= CURDATE()";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("isis", $HrId, $Status,
                      $EId, $Date);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
public function getLeaveRequests()
{
    $sql = "SELECT leave_requests.leave_id,
                employees.name AS employee_name,
                leave_requests.leave_type,
                leave_requests.start_date,
                leave_requests.end_date,
                leave_requests.reason,
                leave_requests.medical_report,
                leave_requests.status
            FROM leave_requests
            INNER JOIN employees
                ON leave_requests.e_id = employees.e_id
            ORDER BY leave_requests.created_at DESC,
                    leave_requests.leave_id DESC";

    $stmt = $this->conn->prepare($sql);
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

public function updateLeaveStatus($leaveId, $decision, $hrId)
{
    $sql = "UPDATE leave_requests
            SET status = ?, hr_id = ?
            WHERE leave_id = ?
            AND status = 'Pending'
            AND (hr_id IS NULL OR hr_id = ?)";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("siii", $decision, $hrId, $leaveId, $hrId);
    $stmt->execute();

    $updated = $stmt->affected_rows > 0;

    $stmt->close();

    return $updated;
}
public function getHiringRequests($hrId)
{
    $sql = "SELECT hiring_requests.request_id,
                dept_manager.name AS manager_name,
                dept_manager.dept AS department,
                hiring_requests.request_type,
                hiring_requests.designation,
                hiring_requests.description,
                hiring_requests.status,
                hiring_requests.hr_response
            FROM hiring_requests
            INNER JOIN dept_manager
                ON hiring_requests.d_id = dept_manager.d_id
            WHERE hiring_requests.hr_id = ?
            ORDER BY hiring_requests.created_at DESC,
                    hiring_requests.request_id DESC";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("i", $hrId);
    $stmt->execute();

    $result = $stmt->get_result();
    $requestList = array();

    while ($row = $result->fetch_assoc())
    {
        $requestList[] = $row;
    }

    $stmt->close();

    return $requestList;
}

public function updateHiringStatus($requestId, $decision, $response, $hrId)
{
    $sql = "UPDATE hiring_requests
            SET status = ?, hr_response = ?
            WHERE request_id = ?
            AND hr_id = ?
            AND status = 'Pending'";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ssii", $decision, $response,
                      $requestId, $hrId);

    $stmt->execute();

    $updated = $stmt->affected_rows > 0;

    $stmt->close();

    return $updated;
} 
    public function employeeExists($EmployeeId, $Email)
{
    $sql = "SELECT e_id FROM employees
            WHERE employee_id = ? OR email = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("ss", $EmployeeId, $Email);
    $stmt->execute();
    $stmt->store_result();

    $exist = $stmt->num_rows() > 0;

    $stmt->close();

    return $exist;
}
public function createEmployee($EmployeeId, $Name, $Email, $Phone,
                               $Emergency, $Department, $Position,
                               $Gender, $DOB, $BloodGroup, $Address,
                               $Password)
{
    $hashpassword = password_hash($Password, PASSWORD_DEFAULT);

    $sql = "INSERT INTO employees
            (employee_id, name, email, phone, emergency_contact,
             department, position, gender, dob, blood_group,
             address, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ssssssssssss",
                      $EmployeeId, $Name, $Email, $Phone,
                      $Emergency, $Department, $Position,
                      $Gender, $DOB, $BloodGroup, $Address,
                      $hashpassword);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
public function getEmployeeById($EmployeeId)
{
    $sql = "SELECT employee_id, name, department, position
            FROM employees WHERE employee_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $EmployeeId);
    $stmt->execute();

    $result = $stmt->get_result();
    $employee = $result->fetch_assoc();

    $stmt->close();

    return $employee;
}
public function updateEmployee($EmployeeId, $Name,
                               $Department, $Position)
{
    $sql = "UPDATE employees
            SET name = ?, department = ?, position = ?
            WHERE employee_id = ?";

    $stmt = $this->conn->prepare($sql);

    $stmt->bind_param("ssss", $Name, $Department,
                      $Position, $EmployeeId);

    $success = $stmt->execute();

    $stmt->close();

    return $success;
}
public function removeEmployee($EmployeeId)
{
    $sql = "DELETE FROM employees WHERE employee_id = ?";

    $stmt = $this->conn->prepare($sql);
    $stmt->bind_param("s", $EmployeeId);

    try
    {
        $stmt->execute();
        $success = $stmt->affected_rows > 0;
    }
    catch(mysqli_sql_exception $e)
    {
        $success = false;
    }

    $stmt->close();

    return $success;
}
public function getTotalEmployees()
{
    $sql = "SELECT COUNT(*) AS total FROM employees";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total"];
}

public function getPendingLeaves()
{
    $sql = "SELECT COUNT(*) AS total
            FROM leave_requests
            WHERE status = 'Pending'";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total"];
}

public function getTotalNotices()
{
    $sql = "SELECT COUNT(*) AS total FROM notices";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total"];
}
public function getPresentToday()
{
    $sql = "SELECT COUNT(*) AS total
            FROM attendance
            WHERE attendance_date = CURDATE()
            AND status = 'Present'";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total"];
}
public function getAbsentToday()
{
    $sql = "SELECT COUNT(*) AS total
            FROM attendance
            WHERE attendance_date = CURDATE()
            AND status = 'Absent'";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total"];
}
public function getApprovedLeaves()
{
    $sql = "SELECT COUNT(*) AS total
            FROM leave_requests
            WHERE status = 'Approved'";

    $stmt = $this->conn->prepare($sql);
    $stmt->execute();

    $result = $stmt->get_result();
    $row = $result->fetch_assoc();

    $stmt->close();

    return $row["total"];
}

}
?>