<?php
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../model/student.php';
class studentdao
{   
    private mysqli $conn;
    public function __construct()
    {
        $database = new Database();
        $this->conn = $database->getConnection();
    }
    public function getAllStudents(): array
    {
        $students = [];
        $sql = "SELECT * FROM students";
        $result = $this->conn->query($sql);
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $student = new Student(
                    $row['id'],
                    $row['name'],
                    $row['age'],
                    $row['email']
                );
                $students[] = $student;
            }
        }
        return $students;
    }
}
