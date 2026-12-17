<?php

require_once __DIR__ . "/db.php";

class Feeding
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM feeding_schedule ORDER BY id ASC";
        return mysqli_query($this->conn, $sql);
    }

}

?>
