<?php
// Name: Michael Onyekachi Ejere | ID: 22443926 | Question 1
declare(strict_types=1);

class StudentRecord
{
    private array $scores = [];

    public function __construct(public readonly string $studentId, private string $name)
    {
        if (!preg_match('/^\d{8}$/', $studentId)) {
            throw new InvalidArgumentException('Student ID must be 8 digits');
        }
        $this->setName($name);
    }

    public function setName(string $name): void
    {
        $name = trim($name);
        if ($name === '') {
            throw new InvalidArgumentException('Name cannot be empty');
        }
        $this->name = $name;
    }

    public function getName(): string { return $this->name; }

    public function addScore(string $courseCode, float $score): bool
    {
        if (!preg_match('/^[A-Z]{4} \d{3}$/', $courseCode)) return false;
        if ($score < 0 || $score > 100) return false;
        if (isset($this->scores[$courseCode])) return false;
        $this->scores[$courseCode] = $score;
        return true;
    }

    public function getScore(string $courseCode): ?float { return $this->scores[$courseCode] ?? null; }

    public function getCourseCount(): int { return count($this->scores); }

    public function getAverage(): float
    {
        if (count($this->scores) === 0) return 0;
        return round(array_sum($this->scores) / count($this->scores), 2);
    }

    public function getGrade(string $courseCode): string
    {
        if (!isset($this->scores[$courseCode])) return 'N/A';
        $s = $this->scores[$courseCode];
        return match (true) {
            $s >= 80 => 'A',
            $s >= 75 => 'B+',
            $s >= 70 => 'B',
            $s >= 65 => 'C+',
            $s >= 60 => 'C',
            $s >= 55 => 'D+',
            $s >= 50 => 'D',
            $s >= 45 => 'E',
            default => 'F',
        };
    }
}
