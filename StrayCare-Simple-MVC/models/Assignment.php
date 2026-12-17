<?php
require_once __DIR__ . "/db.php";
class Assignment
{
    private $conn;
    public function __construct($conn)
    {
        $this->conn = $conn;
    }
    public function insert($reportId, $volunteerId, $task)
    {
        $sql = "INSERT INTO assignments (reportId, volunteerId, task)
                VALUES ('$reportId', '$volunteerId', '$task')";
        return mysqli_query($this->conn, $sql);
    }
    public function find($reportId, $volunteerId)
    {
        $sql = "SELECT * FROM assignments WHERE reportId='$reportId' AND volunteerId='$volunteerId'";
        $result = mysqli_query($this->conn, $sql);
        return mysqli_fetch_assoc($result);
    }
    public function getAll()
    {
        $sql = "SELECT * FROM assignments";
        return mysqli_query($this->conn, $sql);
    }
    public function getAllTasks()
    {
        $sql = "SELECT assignments.reportId, assignments.task,
               volunteers.id AS volunteerId, volunteers.name AS volunteerName,
               reports.animalType, reports.otherAnimalType,
               reports.animalCondition, reports.area
        FROM assignments
        INNER JOIN reports ON assignments.reportId = reports.id
        INNER JOIN volunteers ON assignments.volunteerId = volunteers.id
        ORDER BY assignments.reportId DESC, volunteers.id ASC";
        return mysqli_query($this->conn, $sql);
    }
}
?>
