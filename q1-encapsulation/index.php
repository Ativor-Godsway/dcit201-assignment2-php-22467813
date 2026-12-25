<?php
declare(strict_types=1);

// Name: Ativor Godsway Kwabla
// Student ID: 22467813
// Question 1: Encapsulation, test program

require_once __DIR__ . "/StudentRecord.php";

// Turns true/false into text so it can be printed
function result(bool $value): string
{
    return $value ? "added" : "rejected";
}

$record = new StudentRecord("22467813", "  Ama Mensah ");
echo "Student: " . $record->getName() . " (" . $record->studentId . ")\n";
echo "Average with no scores: " . $record->getAverage() . "\n";

echo "\nAdding scores:\n";
echo "DCIT 201, 82: " . result($record->addScore("DCIT 201", 82)) . "\n";
echo "DCIT 203, 76.5: " . result($record->addScore("DCIT 203", 76.5)) . "\n";
echo "MATH 223, 58: " . result($record->addScore("MATH 223", 58)) . "\n";
echo "STAT 201, 40: " . result($record->addScore("STAT 201", 40)) . "\n";

echo "\nScores that should be rejected:\n";
echo "Above 100: " . result($record->addScore("DCIT 205", 105)) . "\n";
echo "Below 0: " . result($record->addScore("DCIT 205", -5)) . "\n";
echo "Duplicate course: " . result($record->addScore("DCIT 201", 90)) . "\n";
echo "Bad course code: " . result($record->addScore("dcit201", 70)) . "\n";

echo "\nCourses: " . $record->getCourseCount() . "\n";
echo "Average: " . $record->getAverage() . "\n";
echo "DCIT 201 score: " . $record->getScore("DCIT 201") . "\n";

echo "\nGrades:\n";
foreach (["DCIT 201", "DCIT 203", "MATH 223", "STAT 201", "DCIT 299"] as $course) {
    echo $course . ": " . $record->getGrade($course) . "\n";
}

echo "\nErrors that should be caught:\n";
try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name: " . $e->getMessage() . "\n";
}
try {
    new StudentRecord("12345", "Kofi");
} catch (InvalidArgumentException $e) {
    echo "Bad ID: " . $e->getMessage() . "\n";
}
try {
    print_r($record->scores);
} catch (Error $e) {
    echo "Reading scores: " . $e->getMessage() . "\n";
}
try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Changing ID: " . $e->getMessage() . "\n";
}
