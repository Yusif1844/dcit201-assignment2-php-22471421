<?php
declare(strict_types=1);

// Name: Abdul Samed Yusif
// Student ID: 22471421
// Question 4: Abstraction - Test Program

require_once 'Exportable.php';
require_once 'Timestampable.php';
require_once 'ReportExporter.php';
require_once 'CsvExporter.php';
require_once 'MarkdownExporter.php';


// Function to save reports
function saveReport(Exportable $e, array $rows, string $basename): string
{
    // Create output folder if it does not exist
    if (!is_dir('output')) {
        mkdir('output', 0777, true);
    }

    // Create the file path
    $filePath = 'output/' . $basename . '.' . $e->getFileExtension();

    // Save the report
    file_put_contents($filePath, $e->export($rows));

    return $filePath;
}


// Student scores
$students = [
    [
        "Name" => "Abdul Samed Yusif",
        "DCIT 201" => 85,
        "MATH 121" => 78,
        "STAT 111" => 72
    ],
    [
        "Name" => "Ahmed Ibrahim",
        "DCIT 201" => 90,
        "MATH 121" => 82,
        "STAT 111" => 88
    ],
    [
        "Name" => "Mariam Ali",
        "DCIT 201" => 76,
        "MATH 121" => 80,
        "STAT 111" => 84
    ]
];


// Create the exporters
$csvExporter = new CsvExporter(
    "Student Academic Report",
    "2026-12-29"
);

$markdownExporter = new MarkdownExporter(
    "Student Academic Report",
    "2026-12-29"
);


// Display CSV report
echo "===== CSV REPORT =====\n";

echo $csvExporter->export($students);

echo "\n\n";


// Display Markdown report
echo "===== MARKDOWN REPORT =====\n";

echo $markdownExporter->export($students);

echo "\n\n";


// Save both reports
echo "===== SAVING REPORTS =====\n";

$csvPath = saveReport($csvExporter, $students, "student_scores");

$markdownPath = saveReport($markdownExporter, $students, "student_scores");

echo "CSV report saved to: " . $csvPath . "\n";

echo "Markdown report saved to: " . $markdownPath . "\n";


// Test abstract class
echo "\n===== TESTING ABSTRACT CLASS =====\n";

try {
    $report = new ReportExporter(
        "Test Report",
        "2026-12-29"
    );
} catch (Error $e) {
    echo "Error: Cannot create an object from an abstract class.\n";
}

echo "\n===== END OF TESTING =====\n";