<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q1: Encapsulation

declare(strict_types = 1);

class StudentRecord {
    public function __construct(
          public readonly string $studentId,
          private string $name
    ) {
       if(!preg_match("/^\\d{8}$/", $studentId)) {
           throw new InvalidArgumentException("Student ID must be exactly 8 digits!");
       }
       $this->setName($name);
    }


    private array $scores = [];

    # Trimming the student's name
    public function setName(string $name): void {
        $name = trim($name);

        if($name == "") {
            throw new InvalidArgumentException("Name cannot be empty!");
        }
        $this->name = $name;
    }


    # Getting the student's name
    public function getName(): string {
        return $this->name;
    }


    # Adding a course score

    public function addScore(string $courseCode, float $score): bool {
        if(!preg_match("/^[A-Z]{4} \\d{3}$/", $courseCode)) {
            return false;
        }

        if($score < 0 || $score > 100) {
            return false;
        }

        if(array_key_exists($courseCode, $this->scores)) {
            return false;
        }
        $this->scores[$courseCode] = $score;

        return true;
    }


    # Getting a particular course score, the course count and average

    public function getScore(string $courseCode): ?float {
        return $this->scores[$courseCode] ?? null;
    }
    public function getCourseCount(): int {
        return count($this->scores);
    }

    public function getAverage(): float {
        if(count($this->scores) === 0) {
            return 0.0;
        }
        $total = array_sum($this->scores);
        return round($total / count($this->scores), 2);
    }


    # Getting the grade

    public function getGrade(string $courseCode): string {
        $score = $this->getScore($courseCode);
        if($score === null) {
            return "N/A";
        }
        return match(true) {
            $score >= 80 => "A",
            $score >= 75 => "B+",
            $score >= 70 => "B",
            $score >= 65 => "C+",
            $score >= 60 => "C",
            $score >= 55 => "D+",
            $score >= 50 => "D",
            $score >= 45 => "E",
            $score >= 0 => "F",
        };
    }
}
