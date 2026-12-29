<?php

# Name: Egyir, Samuela Akosua Twumwaa

# ID: 22480163

# Q4: Abstraction


declare(strict_types = 1);

require_once "CsvExporter.php";
require_once "MarkdownExporter.php";
require_once "saveReport.php";


# Student scores in rows
$rows = [
    [
        "StudentID" => "22440001",
        "Name" => "Cirrus Do",
        "DCIT 201" => 90
    ],

    [
        "StudentID" => "22440002",
        "Name" => "Saoirse Lang",
        "DCIT 201" => 70
    ],

    [
        "StudentID" => "22440003",
        "Name" => "Robert Smith",
        "DCIT 201" => 55
    ]
];


# Creating exporters
$csvExporter = new CsvExporter("Lab Scores Report", "2026-12-28");

$markdownExporter = new MarkdownExporter("Lab Scores Report", "2026-12-28");


echo "=== CSV REPORT ===\n";

echo $csvExporter->export($rows) . "\n";


echo "\n=== MARKDOWN REPORT ===\n";

echo $markdownExporter->export($rows) . "\n";



echo "\n=== SAVE REPORTS ===\n";
$csvPath = saveReport($csvExporter, $rows, "student_scores");
$markdownPath = saveReport($markdownExporter, $rows, "student_scores");

echo "CSV saved to: " . $csvPath . "\n";
echo "Markdown saved to: " . $markdownPath . "\n";



echo "\n=== ABSTRACT CLASS TEST ===\n";

try {
    $report = new ReportExporter("Lab Scores Report", "2026-12-28");
}
catch(Error $e) {
    echo "Caught error: " . $e->getMessage() . "\n";
}
