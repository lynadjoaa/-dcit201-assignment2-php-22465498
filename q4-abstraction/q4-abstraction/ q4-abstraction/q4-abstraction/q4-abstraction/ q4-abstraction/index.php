<?php
declare(strict_types=1);

// Name: Marilyn Dziedzorm Ayitey
// Student ID: 22465498
// Question 4: Abstraction

require_once __DIR__ . '/Exportable.php';
require_once __DIR__ . '/Timestampable.php';
require_once __DIR__ . '/ReportExporter.php';
require_once __DIR__ . '/CsvExporter.php';
require_once __DIR__ . '/MarkdownExporter.php';

// Function to save exported reports
function saveReport(
    Exportable $exporter,
    array $rows,
    string $basename
): string {
    $outputDirectory = __DIR__ . '/output';

    if (!is_dir($outputDirectory)) {
        mkdir($outputDirectory, 0777, true);
    }

    $filename = $basename . '.' . $exporter->getFileExtension();
    $filepath = $outputDirectory . '/' . $filename;

    file_put_contents($filepath, $exporter->export($rows));

    return $filepath;
}

// Sample student records
$rows = [
    [
        'Name' => 'Marilyn',
        'Course' => 'DCIT 201',
        'Score' => 85
    ],
    [
        'Name' => 'Ama',
        'Course' => 'STAT 221',
        'Score' => 78
    ],
    [
        'Name' => 'John',
        'Course' => 'MATH 201',
        'Score' => 65
    ]
];

$date = date('Y-m-d');

echo "===== CSV REPORT =====" . PHP_EOL;

$csvExporter = new CsvExporter(
    "Student Results",
    $date
);

echo $csvExporter->export($rows);

echo PHP_EOL . "===== MARKDOWN REPORT =====" . PHP_EOL;

$markdownExporter = new MarkdownExporter(
    "Student Results",
    $date
);

echo $markdownExporter->export($rows);

// Save both reports
echo PHP_EOL . "===== SAVING REPORTS =====" . PHP_EOL;

$csvPath = saveReport(
    $csvExporter,
    $rows,
    "student-results"
);

$markdownPath = saveReport(
    $markdownExporter,
    $rows,
    "student-results"
);

echo "CSV report saved to: " . $csvPath . PHP_EOL;
echo "Markdown report saved to: " . $markdownPath . PHP_EOL;

// Test abstract class instantiation
echo PHP_EOL . "===== ABSTRACT CLASS TEST =====" . PHP_EOL;

try {
    $report = new ReportExporter("Test Report", $date);
} catch (Error $e) {
    echo "Error: Cannot instantiate an abstract class." . PHP_EOL;
}

echo PHP_EOL . "===== TEST COMPLETE =====" . PHP_EOL;
