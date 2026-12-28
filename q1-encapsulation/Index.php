<?php
declare(strict_types=1);
// Name: Adu-Boahen Samuel
//  Student ID: 22483254 
//  Question 1
require_once 'StudentRecord.php';

$record = new StudentRecord('22486294', 'Ama Mensah');

echo "Student: {$record->getName()} (ID: {$record->studentId})" . PHP_EOL;

// Valid scores
var_dump(['add DCIT 201 (85.0)' => $record->addScore('DCIT 201', 85.0)]);
var_dump(['add STAT 201 (72.5)' => $record->addScore('STAT 201', 72.5)]);
var_dump(['add MATH 205 (58.0)' => $record->addScore('MATH 205', 58.0)]);

// Invalid scores / rejections
var_dump(['add >100 (105.0)' => $record->addScore('CSCD 201', 105.0)]);
var_dump(['add duplicate DCIT 201' => $record->addScore('DCIT 201', 90.0)]);
var_dump(['add bad code (dcit201)' => $record->addScore('dcit201', 80.0)]);

// Summary & grades
echo "Courses: " . $record->getCourseCount() . PHP_EOL;
echo "Average: " . $record->getAverage() . PHP_EOL;
echo "Grade DCIT 201: " . $record->getGrade('DCIT 201') . PHP_EOL;
echo "Grade STAT 201: " . $record->getGrade('STAT 201') . PHP_EOL;
echo "Grade CSCD 201 (missing): " . $record->getGrade('CSCD 201') . PHP_EOL;

// Empty name rejected
try {
    $record->setName('   ');
} catch (Throwable $e) {
    echo "Empty name rejected: " . $e->getMessage() . PHP_EOL;
}

// $scores cannot be accessed from outside
try {
    // @phpstan-ignore-next-line
    $scores = $record->scores;
} catch (Throwable $e) {
    echo "\$scores access blocked: " . $e->getMessage() . PHP_EOL;
}

// $studentId cannot be changed
try {
    // @phpstan-ignore-next-line
    $record->studentId = '99999999';
} catch (Throwable $e) {
    echo "\$studentId mutation blocked: " . $e->getMessage() . PHP_EOL;
}