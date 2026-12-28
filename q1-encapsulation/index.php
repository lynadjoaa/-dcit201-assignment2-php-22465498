<?php
declare(strict_types=1);

require_once __DIR__ . '/StudentRecord.php';

// Create a student record
$student = new StudentRecord("22465498", "Marilyn Dziedzorm Ayitey");

echo "===== STUDENT RECORD =====" . PHP_EOL;

echo "Student ID: " . $student->studentId . PHP_EOL;
echo "Student Name: " . $student->getName() . PHP_EOL;

// Add valid scores
echo PHP_EOL . "===== ADDING SCORES =====" . PHP_EOL;

echo "DCIT 201: ";
var_dump($student->addScore("DCIT 201", 85));

echo "STAT 221: ";
var_dump($student->addScore("STAT 221", 78));

echo "MATH 201: ";
var_dump($student->addScore("MATH 201", 65));

// Test invalid score
echo PHP_EOL . "===== INVALID SCORE TEST =====" . PHP_EOL;

echo "Score above 100: ";
var_dump($student->addScore("DCIT 203", 120));

// Test duplicate course
echo PHP_EOL . "===== DUPLICATE COURSE TEST =====" . PHP_EOL;

echo "Duplicate DCIT 201: ";
var_dump($student->addScore("DCIT 201", 90));

// Test invalid course code
echo PHP_EOL . "===== INVALID COURSE CODE TEST =====" . PHP_EOL;

echo "Invalid course code: ";
var_dump($student->addScore("dcit201", 75));

// Display course information
echo PHP_EOL . "===== COURSE INFORMATION =====" . PHP_EOL;

echo "Number of courses: " . $student->getCourseCount() . PHP_EOL;
echo "Average score: " . $student->getAverage() . PHP_EOL;

// Display grades
echo PHP_EOL . "===== GRADES =====" . PHP_EOL;

echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . PHP_EOL;
echo "STAT 221 Grade: " . $student->getGrade("STAT 221") . PHP_EOL;
echo "MATH 201 Grade: " . $student->getGrade("MATH 201") . PHP_EOL;
echo "DCIT 203 Grade: " . $student->getGrade("DCIT 203") . PHP_EOL;

// Test changing an empty name
echo PHP_EOL . "===== EXCEPTION TESTS =====" . PHP_EOL;

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Empty name error: " . $e->getMessage() . PHP_EOL;
}

// Test accessing private scores
try {
    echo $student->scores;
} catch (Error $e) {
    echo "Private property error: Cannot access private scores." . PHP_EOL;
}

// Test changing readonly student ID
try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Readonly property error: Cannot modify student ID." . PHP_EOL;
}

echo PHP_EOL . "===== TEST COMPLETE =====" . PHP_EOL;
