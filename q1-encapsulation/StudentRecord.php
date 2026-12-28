<?php
declare(strict_types= 1);

// Kweku Agyemfra Boateng
// 22458959

// Q1: Encapsulation

class StudentRecord{

   

    public function __construct(public readonly string $studentId, private string $name,){
        
        if (strlen($studentId) != 8) {
            throw new InvalidArgumentException('Invalid ID (Student ID must be exactly 8 digits)');
        }

        $this -> name = $name;
        
    }

     /** @var array<string, float> */
    private array $scores = [];

    

    public function setName(string $name): void{
        $name = trim($name);

        if($name == ''){
            throw new InvalidArgumentException('Error: Enter a name');
        }
    }

    public function getName(): string{
        return $this -> name;
    }

    public function addScore(string $courseCode, float $score): bool{
        if(!preg_match('/^[A-Z]{4} \d{3}$/D', $courseCode) || $score < 0 || $score > 100){
            return false;
        }
        else if(array_key_exists($courseCode, $this -> scores)){
            return false;
        }

       $this->scores[$courseCode] = $score;
       return true;
    }

    public function getScore(string $courseCode): float{
        return $this -> scores[$courseCode];
    }

    public function getCourseCount(): int{
        return count($this -> scores);
    }

    public function getAverage(): float{
        if (empty($this -> scores)) {
            return 0.0;
        }

        return round(array_sum($this -> scores) / count($this -> scores), 2);
    }

    public function getGrade(string $courseCode): string{
        if (!array_key_exists($courseCode, $this -> scores)) {
            return 'N/A';
        }

        $score = $this -> scores[$courseCode];

        return match (true) {
            $score >= 80 => 'A',
            $score >= 75 => 'B+',
            $score >= 70 => 'B',
            $score >= 65 => 'C+',
            $score >= 60 => 'C',
            $score >= 55 => 'D+',
            $score >= 50 => 'D',
            $score >= 45 => 'E',
            default => 'F',
        };
    }

    


    

}
