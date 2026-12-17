<?php

require_once __DIR__ . "/db.php";

class Report
{
    private $conn;

    public function __construct($conn)
    {
        $this->conn = $conn;
    }

    public function getAll()
    {
        $sql = "SELECT * FROM reports ORDER BY id DESC";
        return mysqli_query($this->conn, $sql);
    }

    public function insert($animalType, $otherAnimalType, $animalCount, $animalCondition, $area, $isEmergency)
    {
        $sql = "INSERT INTO reports
                (animalType, otherAnimalType, animalCount,
                 animalCondition, area, isEmergency)
                VALUES
                ('$animalType', '$otherAnimalType', $animalCount,
                 '$animalCondition', '$area', $isEmergency)";
        return mysqli_query($this->conn, $sql);
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM reports WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }
    public function assign($id)
    {
        $sql = "UPDATE reports SET status='assigned' WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }
    public function delete($id)
    {
        $sql = "DELETE FROM reports WHERE id='$id'";
        return mysqli_query($this->conn, $sql);
    }
}

?>
