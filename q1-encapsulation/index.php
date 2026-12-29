<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q1: Encapsulation


declare(strict_types = 1);

require_once "StudentRecord.php";

# Creating a record

try {
    $student = new StudentRecord("22440001", "Cirrus Do");

    # Adding valid scores
    echo "=== VALID SCORES === \n";

    var_dump($student->addScore("DCIT 201", 85.0));
    var_dump($student->addScore("DCIT 203", 76.0));
    var_dump($student->addScore("DCIT 207", 63.0));


    # Adding a score above 100
    echo "=== INVALID SCORES === \n";
    var_dump($student->addScore("DCIT 209", 115.0));


    # Duplicate course
    var_dump($student->addScore("DCIT 203", 71.0));


    # Badly formatted course code
    var_dump($student->addScore("dcit207", 61.0));


    # Showing student details
    echo "\n=== STUDENT DETAILS ===\n";

    echo "Name: " . $student->getName() . "\n";
    echo "Student ID: " . $student->studentId() . "\n";
    echo "Course count: " . $student->getCourseCount() . "\n";
    echo "Average: " . $student->getAverage() . "\n";


    # Showing some grades
    echo "\n=== GRADES ===\n";

    echo "DCIT 201: " . $student->getGrade("DCIT 201") . "\n";
    echo "DCIT 203: " . $student->getGrade("DCIT 203") . "\n";
    echo "DCIT 207: " . $student->getGrade("DCIT 207") . "\n";
    echo "DCIT 999: " . $student->getGrade("DCIT 999") . "\n";


    # Showing a rejected empty name
    echo "\n=== EMPTY NAME TEST ===\n";

    try {
        $student->setName("   ");
    }
    catch (InvalidArgumentException $e) {
        echo "Invalid name: " . $e->getMessage() . "\n";
    }


    # Showing scores cannot be accessed outside
    echo "\n=== PRIVATE SCORES TEST ===\n";

    try {
        var_dump($student->scores);
    }
    catch (Error $e) {
        echo "Private scores: " . $e->getMessage() . "\n";
    }


    # Showing a student ID cannot be changed
    echo "\n=== READONLY STUDENT ID TEST ===\n";

    try {
        $student->studentId = "22440002";
    }
    catch (Error $e) {
        echo "Invalid ID: " . $e->getMessage() . "\n";
    }

} catch (InvalidArgumentException $e) {
    echo "Error: " . $e->getMessage();
}
