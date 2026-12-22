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

    return $result;
}
}
?>