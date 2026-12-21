<?php

class Database
{
    private $host = "localhost";
    private $user = "root";
    private $pass = "";
    private $dbname = "admin_db";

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
            die("Connection Failed: " . $this->conn->connect_error);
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


    public function userExist($UserName, $WorkEmail)
    {
        $sql = "SELECT AdminID FROM admins
                WHERE UserName = ? OR WorkEmail = ?";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param("ss", $UserName, $WorkEmail);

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
        $AdminID,
        $WorkEmail,
        $MobileNumber,
        $Password,
        $SecurityQuestion,
        $SecurityAnswer
    )
    {
        $HashedPassword = password_hash(
            $Password, PASSWORD_DEFAULT
        );

        $HashedSecurityAnswer = password_hash(
            $SecurityAnswer, PASSWORD_DEFAULT
        );

        $sql = "INSERT INTO admins
                (
                    FullName,
                    UserName,
                    DOB,
                    Gender,
                    NidNumber,
                    AdminID,
                    WorkEmail,
                    MobileNumber,
                    Password,
                    SecurityQuestion,
                    SecurityAnswer
                )
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)";

        $stmt = $this->conn->prepare($sql);

        $stmt->bind_param(
            "sssssssssss",
            $FullName,
            $UserName,
            $DOB,
            $Gender,
            $NidNumber,
            $AdminID,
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
                FROM admins
                WHERE UserName = ?";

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
}

?>