<?php
if ($argc < 2) {
    die("Usage: php run.php <names_file.txt> [year] [department] [event]\n");
}

require_once __DIR__ . '/../classes/fpdf.php';
require_once __DIR__ . '/../classes/fpdi/src/autoload.php';

use setasign\Fpdi\Fpdi;

$names_file = $argv[1];
if (!file_exists($names_file)) {
    die("Error: File not found: $names_file\n");
}

$year = isset($argv[2]) ? $argv[2] : '3rd';
$department = isset($argv[3]) ? $argv[3] : 'CSE';
$event = isset($argv[4]) ? $argv[4] : 'SAMYOGA';

$names = file($names_file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

$certificate_directory = __DIR__ . "/generated-certificates/";
if (!is_dir($certificate_directory)) {
    mkdir($certificate_directory, 0777, true);
}

// Delete old files
$old_files = glob($certificate_directory . "*.pdf");
foreach ($old_files as $file) {
    if (is_file($file)) {
        unlink($file);
    }
}

$count = 0;
foreach ($names as $raw_name) {
    $name = ucwords(strtolower(trim($raw_name)));
    if (empty($name)) continue;

    $pdf = new Fpdi('L', 'mm', 'A4');
    $pdf->AddPage();
    
    // Set template source file
    $pdf->setSourceFile(__DIR__ . '/template.pdf');
    $tplIdx = $pdf->importPage(1);
    $pdf->useTemplate($tplIdx, 0, 0, 297, 210);

    // 1. Draw Name
    $pdf->SetFont('Times', 'BI', 32);
    $pdf->SetTextColor(20, 35, 60);
    $pdf->SetXY(0, 95);
    $pdf->Cell(297, 15, $name, 0, 0, 'C');

    // 2. Draw Year (First gap on line 1: of [3rd] year)
    $pdf->SetFont('Times', 'BI', 14);
    $year_w = $pdf->GetStringWidth($year);
    $year_x = 77.38 + (30.87 - $year_w) / 2;
    $pdf->Text($year_x, 130.0, $year);

    // 3. Draw Department (Second gap on line 1: [CSE] department)
    $pdf->SetFont('Times', 'BI', 14);
    $dept_w = $pdf->GetStringWidth($department);
    $dept_x = 119.99 + (7.35 - $dept_w) / 2;
    $pdf->Text($dept_x, 130.0, $department);

    // 4. Draw Event (Third gap on line 2: event [Cryptohunt] for college...)
    $pdf->SetFont('Times', 'BI', 14);
    $event_w = $pdf->GetStringWidth($event);
    $event_x = 91.76 + (33.80 - $event_w) / 2;
    $pdf->Text($event_x, 135.8, $event);

    // Save PDF file
    $filename = $certificate_directory . preg_replace('/[^a-zA-Z0-9_-]/', '_', $name) . '.pdf';
    $pdf->Output('F', $filename);
    $count++;
    echo "Processing $count / " . count($names) . ": $name\n";
}

echo "Successfully generated $count vector PDF certificates!\n";
?>
