<?php

class Student
{
    public string $studentId;
    public string $fullName;
    public string $gender;
    public int $birthYear;
    public float $scoreHtml;
    public float $scoreCss;
    public float $scorePhp;

    public function __construct(
        string $studentId,
        string $fullName,
        string $gender,
        int $birthYear,
        float $scoreHtml,
        float $scoreCss,
        float $scorePhp
    ) {
        $this->studentId = $studentId;
        $this->fullName = $fullName;
        $this->gender = $gender;
        $this->birthYear = $birthYear;
        $this->scoreHtml = $scoreHtml;
        $this->scoreCss = $scoreCss;
        $this->scorePhp = $scorePhp;
    }

    public function getAge(): int
    {
        $currentYear = (int) date('Y');
        return $currentYear - $this->birthYear;
    }

    public function getTotalScore(): float
    {
        return $this->scoreHtml + $this->scoreCss + $this->scorePhp;
    }

    public function getAverage(): float
    {
        return round($this->getTotalScore() / 3, 2);
    }

    public function getRank(): string
    {
        $avg = $this->getAverage();

        if ($avg >= 9.0) {
            return 'Xuất sắc';
        }
        if ($avg >= 8.0) {
            return 'Giỏi';
        }
        if ($avg >= 6.5) {
            return 'Khá';
        }
        if ($avg >= 5.0) {
            return 'Trung bình';
        }
        return 'Yếu';
    }

    public function hasScholarship(): bool
    {
        return $this->getAverage() >= 8.0
            && $this->scoreHtml >= 7.0
            && $this->scoreCss >= 7.0
            && $this->scorePhp >= 7.0;
    }

    public function getScholarship(): string
    {
        return $this->hasScholarship() ? 'Đạt' : 'Không đạt';
    }

    public function showInfo(): void
    {
        $age = $this->getAge();
        $total = $this->getTotalScore();
        $average = $this->getAverage();
        $rank = htmlspecialchars($this->getRank(), ENT_QUOTES, 'UTF-8');
        $scholarshipText = htmlspecialchars($this->getScholarship(), ENT_QUOTES, 'UTF-8');
        $scholarshipBadge = $this->hasScholarship()
            ? "<span class=\"badge bg-success\">{$scholarshipText}</span>"
            : "<span class=\"badge bg-secondary\">{$scholarshipText}</span>";
        $studentId = htmlspecialchars($this->studentId, ENT_QUOTES, 'UTF-8');
        $fullName = htmlspecialchars($this->fullName, ENT_QUOTES, 'UTF-8');
        $gender = htmlspecialchars($this->gender, ENT_QUOTES, 'UTF-8');

        echo "
            <tr>
                <td>{$studentId}</td>
                <td>{$fullName}</td>
                <td>{$gender}</td>
                <td>{$this->birthYear}</td>
                <td>{$age}</td>
                <td>{$this->scoreHtml}</td>
                <td>{$this->scoreCss}</td>
                <td>{$this->scorePhp}</td>
                <td>{$total}</td>
                <td>{$average}</td>
                <td>{$rank}</td>
                <td>{$scholarshipBadge}</td>
            </tr>
        ";
    }
}