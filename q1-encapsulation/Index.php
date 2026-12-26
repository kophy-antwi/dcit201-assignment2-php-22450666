<?php
// Name: Antwi Silas
// Student ID: 22450666
// Question 1

declare(strict_types=1);

require_once 'StudentRecord.php';

$student = new StudentRecord('22450666', 'Antwi Silas');
echo "Record for {$student->getName()} ({$student->studentId})\n\n";

function tryAdd(StudentRecord $student, string $course, float $score): void
{
    $result = $student->addScore($course, $score) ? 'added' : 'rejected';
    echo "$course, score $score: $result\n";
}

echo "--- Valid scores ---\n";
tryAdd($student, 'DCIT 201', 82);
tryAdd($student, 'MATH 223', 76.5);
tryAdd($student, 'DCIT 203', 63);

echo "\n--- Invalid scores ---\n";
tryAdd($student, 'UGRC 210', 105);  // score above 100
tryAdd($student, 'DCIT 201', 90);   // duplicate course
tryAdd($student, 'dcit205', 70);    // badly formatted code

echo "\nCourses: {$student->getCourseCount()}\n";
echo "Average: {$student->getAverage()}\n";

echo "\n--- Grades ---\n";
foreach (['DCIT 201', 'MATH 223', 'DCIT 203', 'UGRC 210'] as $course) {
    echo "$course: {$student->getGrade($course)}\n";
}

echo "\n--- Protection checks ---\n";

try {
    $student->setName('   ');
} catch (InvalidArgumentException $e) {
    echo "Empty name: {$e->getMessage()}\n";
}

try {
    print_r($student->scores);
} catch (Error $e) {
    echo "Reading scores: {$e->getMessage()}\n";
}

try {
    $student->studentId = '11111111';
} catch (Error $e) {
    echo "Changing ID: {$e->getMessage()}\n";
}