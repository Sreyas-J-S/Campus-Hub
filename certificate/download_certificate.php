<?php
require_once __DIR__ . '/../classes/db1.php';
require_once __DIR__ . '/../classes/fpdf.php';
require_once __DIR__ . '/../classes/fpdi/src/autoload.php';

use setasign\Fpdi\Fpdi;

// Get USN from query parameter
$usn = isset($_GET['usn']) ? trim($_GET['usn']) : '';

if (empty($usn)) {
    die("Error: USN is required to generate a certificate.");
}

// Fetch participant and event details from database
$stmt = $conn->prepare("
    SELECT p.name, p.branch, p.sem, e.event_title 
    FROM participent p
    LEFT JOIN registered r ON p.usn = r.usn
    LEFT JOIN events e ON r.event_id = e.event_id
    WHERE p.usn = ?
    LIMIT 1
");
$stmt->bind_param("s", $usn);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    die("Error: No participant found with USN: " . htmlspecialchars($usn));
}

$row = $result->fetch_assoc();
$name = ucwords(strtolower($row['name']));
$branch = strtoupper($row['branch']);
$sem = (int)$row['sem'];
$event = !empty($row['event_title']) ? $row['event_title'] : 'SAMYOGA Fest';

// Map semester to year string
$year_str = '1st';
if ($sem == 3 || $sem == 4) {
    $year_str = '2nd';
} elseif ($sem == 5 || $sem == 6) {
    $year_str = '3rd';
} elseif ($sem >= 7) {
    $year_str = '4th';
}

// Instantiate FPDI in Landscape A4 mode
$pdf = new Fpdi('L', 'mm', 'A4');
$pdf->AddPage();

// Set metadata
$pdf->SetTitle('Certificate of Participation - ' . $name);
$pdf->SetAuthor('Campus Hub');

// Set template source file
$pdf->setSourceFile(__DIR__ . '/template.pdf');
// Import page 1
$tplIdx = $pdf->importPage(1);
// Use the template page
$pdf->useTemplate($tplIdx, 0, 0, 297, 210);

// 1. Draw Name (Centered horizontally)
$pdf->SetFont('Times', 'BI', 32);
$pdf->SetTextColor(20, 35, 60); // Elegant dark navy blue
$pdf->SetXY(0, 95);
$pdf->Cell(297, 15, $name, 0, 0, 'C');

// 2. Draw Year (First gap on line 1: of [3rd] year)
$pdf->SetFont('Times', 'BI', 14);
$year_w = $pdf->GetStringWidth($year_str);
$year_x = 77.38 + (30.87 - $year_w) / 2;
$pdf->Text($year_x, 130.0, $year_str);

// 3. Draw Department/Branch (Second gap on line 1: [CSE] department)
$pdf->SetFont('Times', 'BI', 14);
$branch_w = $pdf->GetStringWidth($branch);
$branch_x = 119.99 + (7.35 - $branch_w) / 2;
$pdf->Text($branch_x, 130.0, $branch);

// 4. Draw Event (Third gap on line 2: event [Cryptohunt] for college...)
$pdf->SetFont('Times', 'BI', 14);
$event_w = $pdf->GetStringWidth($event);
$event_x = 91.76 + (33.80 - $event_w) / 2;
$pdf->Text($event_x, 135.8, $event);

// Stream PDF to browser
$pdf->Output('I', 'Certificate_' . $usn . '.pdf');
?>
