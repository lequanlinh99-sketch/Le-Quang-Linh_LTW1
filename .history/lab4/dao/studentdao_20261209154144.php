<?php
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
                    (string) ($row['student_code'] ?? $row['id'] ?? ''),
                    (string) ($row['full_name'] ?? $row['name'] ?? ''),
                    (string) ($row['phone'] ?? ''),
                    (string) ($row['gender'] ?? '')
                );
                $students[] = $student;
            }
        }
        return $students;
    }
}