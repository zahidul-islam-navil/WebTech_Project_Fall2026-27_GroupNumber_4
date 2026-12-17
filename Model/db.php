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
        $sql = "SELECT id FROM employees WHERE employee_id = ? OR email = ?";
        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ss", $employee_id, $email);
        $stmt->execute();
        $stmt->store_result();
        $exist = $stmt->num_rows()>0;
        $stmt->close();
        return $exist;
    }
    public function createuser($employee_id, $name, $email, $phone,
                               $emergency_contact, $department, $position,
                               $gender, $dob, $blood_group, $address,
                               $profile_image, $password)
    {
        $hashpassword = password_hash($password, PASSWORD_DEFAULT);

        $sql = "INSERT INTO employees
                (employee_id, name, email, phone, emergency_contact,
                 department, position, gender, dob, blood_group,
                 address, profile_image, password)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("sssssssssssss",
                          $employee_id, $name, $email, $phone,
                          $emergency_contact, $department, $position,
                          $gender, $dob, $blood_group, $address,
                          $profile_image, $hashpassword);

        $success = $stmt->execute();
        $stmt->close();
        return $success;
    }

    public function loginUser($EmployeeId, $Password)
    {
        $sql = "SELECT id, name, employee_id, password FROM employees WHERE employee_id = ?";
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
    
}
?>