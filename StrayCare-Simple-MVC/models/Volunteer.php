<?php

require_once __DIR__ . "/db.php";

class Volunteer
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function insert($name, $phone, $area, $status)
    {
        $sql = "INSERT INTO volunteers (name, phone, area, status)
                VALUES ('$name', '$phone', '$area', '$status')";
        return mysqli_query($this->conn, $sql);
    }
    public function getAll()
    {
        $sql = "SELECT * FROM volunteers";
        return mysqli_query($this->conn, $sql);
    }
}

?>
