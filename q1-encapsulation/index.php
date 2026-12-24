<?php

declare(strict_types=1);

require_once 'StudentRecord.php';

function show(string $label, mixed $value): void
{
    echo $label . ": " . var_export($value, true) . PHP_EOL;
}

$record = new StudentRecord("22474073", "  Sachey Selorm  ");

show("Name (trimmed)", $record->getName());
show("Student ID", $record->studentId);

show("Add DCIT 201 (85.5)", $record->addScore("DCIT 201", 85.5));
show("Add UGBS 302 (64.5)", $record->addScore("UGBS 302", 64.5));
show("Add MATH 101 (75)", $record->addScore("MATH 101", 75));

show("Score above 100", $record->addScore("PHYS 101", 101));
show("Duplicate DCIT 201", $record->addScore("DCIT 201", 90));
show("Bad course code", $record->addScore("dcit201", 80));

show("Course count", $record->getCourseCount());
show("Average", $record->getAverage());

show("Grade DCIT 201", $record->getGrade("DCIT 201"));
show("Grade UGBS 302", $record->getGrade("UGBS 302"));
show("Grade MATH 101", $record->getGrade("MATH 101"));
show("Grade for a course not added", $record->getGrade("PHYS 101"));

$record->addScore("DCIT 101", 80);
$record->addScore("DCIT 102", 79.5);
$record->addScore("DCIT 103", 44.9);
$record->addScore("DCIT 104", 0);

show("Grade for 80", $record->getGrade("DCIT 101"));
show("Grade for 79.5", $record->getGrade("DCIT 102"));
show("Grade for 44.9", $record->getGrade("DCIT 103"));
show("Grade for 0", $record->getGrade("DCIT 104"));

foreach (["123", "2247407A", "224740731"] as $badId) {
    try {
        new StudentRecord($badId, "Test");
    } catch (InvalidArgumentException $e) {
        echo "Caught for $badId: " . $e->getMessage() . PHP_EOL;
    }
}

try {
    $record->setName("   ");
} catch (InvalidArgumentException $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    echo $record->scores;
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}

try {
    $record->studentId = "99999999";
} catch (Error $e) {
    echo "Caught: " . $e->getMessage() . PHP_EOL;
}