<?php
// Name: Michael Onyekachi Ejere | ID: 22443926 | Question 1
declare(strict_types=1);

require_once 'StudentRecord.php';

function show(string $label, bool $result): void
{
    echo $label . ': ' . ($result ? 'true' : 'false') . PHP_EOL;
}

$student = new StudentRecord('22443926', '  Ama Mensah  ');
echo 'Name: ' . $student->getName() . PHP_EOL;
show('Add DCIT 201', $student->addScore('DCIT 201', 82));
show('Add DCIT 203', $student->addScore('DCIT 203', 67.5));
show('Score above 100', $student->addScore('DCIT 205', 120));
show('Duplicate course', $student->addScore('DCIT 201', 50));
show('Bad course code', $student->addScore('dcit201', 50));
echo 'Courses: ' . $student->getCourseCount() . PHP_EOL;
echo 'DCIT 201 score: ' . $student->getScore('DCIT 201') . PHP_EOL;
echo 'Average: ' . $student->getAverage() . PHP_EOL;
echo 'Grade DCIT 201: ' . $student->getGrade('DCIT 201') . PHP_EOL;
echo 'Grade DCIT 203: ' . $student->getGrade('DCIT 203') . PHP_EOL;
echo 'Grade DCIT 999: ' . $student->getGrade('DCIT 999') . PHP_EOL;

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    print_r($student->scores);
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo 'Caught: ' . $e->getMessage() . PHP_EOL;
}
