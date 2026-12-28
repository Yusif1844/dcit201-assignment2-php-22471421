<?php
declare(strict_types=1);
// Name: Abdul Samed Yusif
// Student ID: 22471421
// Question 1: Encapsulation - Test Program

require_once 'StudentRecord.php';

// Create a student record
$student = new StudentRecord("22471421", "Abdul Samed Yusif");

echo "===== STUDENT ACADEMIC RECORD =====\n";

echo "Student ID: " . $student->studentId . "\n";
echo "Student Name: " . $student->getName() . "\n";

// Test adding valid scores
echo "\n===== ADDING VALID SCORES =====\n";

var_dump($student->addScore("DCIT 201", 85.0));
var_dump($student->addScore("MATH 121", 75.0));
var_dump($student->addScore("STAT 111", 68.0));

// Test invalid score
echo "\n===== TESTING INVALID SCORE =====\n";

var_dump($student->addScore("DCIT 205", 120.0));

// Test duplicate course
echo "\n===== TESTING DUPLICATE COURSE =====\n";

var_dump($student->addScore("DCIT 201", 90.0));

// Test badly formatted course code
echo "\n===== TESTING BAD COURSE CODE =====\n";

var_dump($student->addScore("dcit201", 80.0));

// Display course count and average
echo "\n===== ACADEMIC SUMMARY =====\n";

echo "Number of courses: " . $student->getCourseCount() . "\n";

echo "Average score: " . $student->getAverage() . "\n";

// Display scores and grades
echo "\n===== COURSE GRADES =====\n";

echo "DCIT 201 Score: " . $student->getScore("DCIT 201") . "\n";
echo "DCIT 201 Grade: " . $student->getGrade("DCIT 201") . "\n";

echo "MATH 121 Grade: " . $student->getGrade("MATH 121") . "\n";

echo "STAT 111 Grade: " . $student->getGrade("STAT 111") . "\n";

echo "Unknown Course Grade: " . $student->getGrade("DCIT 202") . "\n";

// Test changing the student's name
echo "\n===== TESTING NAME VALIDATION =====\n";

try {
    $student->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

// Test accessing private scores
echo "\n===== TESTING PRIVATE PROPERTY =====\n";

try {
    var_dump($student->scores);
} catch (Error $e) {
    echo "Error: Cannot access private scores.\n";
}

// Test changing readonly student ID
echo "\n===== TESTING READONLY PROPERTY =====\n";

try {
    $student->studentId = "12345678";
} catch (Error $e) {
    echo "Error: Cannot change readonly student ID.\n";
}

// Test invalid student ID
echo "\n===== TESTING INVALID STUDENT ID =====\n";

try {
    $invalidStudent = new StudentRecord("12345", "Test Student");
} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage() . "\n";
}

echo "\n===== END OF TESTING =====\n";

