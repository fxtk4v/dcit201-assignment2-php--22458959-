<?php
declare(strict_types= 1);

// Kweku Agyemfra Boateng
// 22458959

// Q1: Encapsulation

require_once __DIR__ . '/StudentRecord.php';

$student = new StudentRecord('00200101', 'Akwesi');

// echo 'Student: ' . $student->getName() . ' (' . $student->studentId . ')' . PHP_EOL . PHP_EOL;


// echo '   DCIT 201 (85.5): ' . ($student->addScore('DCIT 201', 85.5) ? 'Added' : 'Rejected') . PHP_EOL;
$score1 = $student -> addScore('DCIT 201', 82.5);
if ($score1 == true){
    echo 'DCIT 201' . ': Added' . PHP_EOL;
}
else if ($score1 == false){
echo 'DCIT 201'. ': Rejected' . PHP_EOL;
}


// echo '   DCIT 203 (72):   ' . ($student->addScore('DCIT 203', 72) ? 'Added' : 'Rejected') . PHP_EOL;
$score2 = $student -> addScore('DCIT 203', 90);
if($score2 == true){
    echo 'DCIT 203' . ': Added'. PHP_EOL;
}
else if ($score2 == false){
    echo 'DCIT 203' . ': Rejected'. PHP_EOL;
}


// 2. Score above 100
// echo '2. Add score above 100:' . PHP_EOL;
// echo '   DCIT 207 (105):  ' . ($student->addScore('DCIT 207', 105) ? 'Added' : 'Rejected') . PHP_EOL;
$invalidScore1 = $student -> addScore('DCIT 211', 100.9);
if($invalidScore1 == true){
    echo 'DCIT 203' . ': Added'. PHP_EOL;
}
else if ($invalidScore1 == false){
    echo 'DCIT 203' . ': Rejected'. PHP_EOL;
}


// echo '3. Add duplicate course:' . PHP_EOL;
// echo '   DCIT 201 (90):   ' . ($student->addScore('DCIT 201', 90) ? 'Added' : 'Rejected') . PHP_EOL;
$invalidScore2 = $student -> addScore('DCIT 201', 95);
if($invalidScore2 == true){
    echo 'DCIT 201' . ': Added'. PHP_EOL;
}
else if ($invalidScore2 == false){
    echo 'DCIT 201' . ': Rejected'. PHP_EOL;
}


// echo '4. Add badly formatted course code:' . PHP_EOL;
// echo '   dcit201 (78):    ' . ($student->addScore('dcit201', 78) ? 'Added' : 'Rejected') . PHP_EOL;
$invalidScore3 = $student -> addScore('Dcit207', 75);
if($invalidScore3 == true){
    echo 'Dcit207' . ': Added'. PHP_EOL;
}
else if($invalidScore3 == false){
    echo 'Dcit207' . ': Rejected'. PHP_EOL;
}



echo 'Average Score: ' . $student->getAverage() . PHP_EOL;

// 6. Grades
echo PHP_EOL;
echo 'DCIT 201 Grade: ' . $student->getGrade('DCIT 201') . PHP_EOL;
echo 'DCIT 203 Grade: ' . $student->getGrade('DCIT 203') . PHP_EOL;
echo 'DCIT 207 Grade: ' . $student->getGrade('DCIT 207') . PHP_EOL;





// 1. Empty name is rejected
try {
    $student->setName('');
} catch (InvalidArgumentException $e) {
    echo 'No name entered!' . $e->getMessage() . PHP_EOL;
}

// 2. $scores cannot be accessed from outside
try {
    $scores = $student->getScore('DCIT 201');
} catch (Error $e) {
    echo 'Can not be accessed' . $e->getMessage() . PHP_EOL;
}

// 3. $studentId cannot be changed
try {
    $student->studentId = '12345678';
} catch (Error $e) {
    echo '3. Modifying $studentId blocked: ' . $e->getMessage() . PHP_EOL;
}



