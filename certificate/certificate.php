<?php
require_once __DIR__ . '/../classes/db1.php';
require_once __DIR__ . '/../classes/fpdf.php';
require_once __DIR__ . '/../classes/fpdi/src/autoload.php';
session_start();

use setasign\Fpdi\Fpdi;

// Ensure admin is logged in (redirect to login if not)
if (!isset($_SESSION['admin'])) {
    header("Location: ../login_form.php");
    exit();
}

$message = "";

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["generate_certificate"])) {
    if (isset($_FILES['name_data_file']) && $_FILES['name_data_file']['error'] === UPLOAD_ERR_OK) {
        $tmp_name = $_FILES['name_data_file']['tmp_name'];
        
        // Read year, department, and event from form inputs
        $year = isset($_POST['year']) ? trim($_POST['year']) : '2026';
        $department = isset($_POST['department']) ? trim($_POST['department']) : 'All';
        $event = isset($_POST['event']) ? trim($_POST['event']) : 'SAMYOGA';

        // Read names from file
        $names = file($tmp_name, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

        if (!empty($names)) {
            // Delete old PDFs in directory
            $certificate_directory = "generated-certificates/";
            if (!is_dir($certificate_directory)) {
                mkdir($certificate_directory, 0777, true);
            }
            $old_files = glob($certificate_directory . "*.pdf");
            foreach ($old_files as $file) {
                if (is_file($file)) {
                    unlink($file);
                }
            }

            // Generate certificates using FPDI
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
            }
            $message = "Successfully generated " . $count . " vector PDF certificates!";
        } else {
            $message = "Error: The uploaded file is empty.";
        }
    } else {
        $message = "Error uploading file.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - Generate Certificates</title>
    <!-- Use relative path to styles.php since we are in certificate/ subfolder -->
    <?php require '../utils/styles.php'; ?>
</head>
<body>
    <!-- Import admin header -->
    <?php require '../utils/adminHeader.php'; ?>

    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <div class="glass-card">
                        <h2 class="text-center" style="margin-bottom: 30px;">Bulk Certificate Generator</h2>
                        <hr>
                        
                        <?php if (!empty($message)) { ?>
                        <div class="alert alert-info text-center" style="background: rgba(0, 242, 234, 0.1); border: 1px solid var(--accent-color); color: #fff;">
                            <?php echo htmlspecialchars($message); ?>
                        </div>
                        <?php } ?>

                        <form action="<?php echo htmlspecialchars($_SERVER["PHP_SELF"]); ?>" method="post" enctype="multipart/form-data">
                            <div class="form-group">
                                <label>Upload Names Text File (.txt):</label>
                                <input type="file" name="name_data_file" class="form-control" required>
                                <p class="help-block" style="font-size: 11px; color: var(--text-muted);">Please upload a plain text file containing one name per line.</p>
                            </div>

                            <div class="form-group">
                                <label>Year / Semester (prints in "of [blank] year"):</label>
                                <input type="text" name="year" class="form-control" value="2026" placeholder="e.g. 3rd, 2026" required>
                            </div>

                            <div class="form-group">
                                <label>Department (prints in "of year [blank] department"):</label>
                                <input type="text" name="department" class="form-control" value="CSE" placeholder="e.g. CSE, Civil" required>
                            </div>

                            <div class="form-group">
                                <label>Event Name (prints in "participating in the [blank] event"):</label>
                                <input type="text" name="event" class="form-control" value="SAMYOGA" placeholder="e.g. Cryptohunt, Fest" required>
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                                <a class="btn btn-default" href="../adminPage.php">
                                    <span class="glyphicon glyphicon-circle-arrow-left"></span> Back
                                </a>
                                <button type="submit" name="generate_certificate" class="btn btn-default">
                                    Generate <span class="glyphicon glyphicon-flash"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Section to display generated certificates -->
            <div class="row" style="margin-top: 40px; margin-bottom: 50px;">
                <div class="col-md-12">
                    <h2 class="section-title text-center">Generated Certificates (PDF)</h2>
                    <hr>
                    <div class="preview-container" style="display: flex; flex-wrap: wrap; justify-content: center; gap: 15px; margin-top: 20px;">
                        <?php
                        $certificate_directory = "generated-certificates/";
                        $certificate_files = glob($certificate_directory . "*.pdf");    
                        if (!empty($certificate_files)) {
                            foreach ($certificate_files as $certificate) {
                                $filename = basename($certificate, ".pdf");
                                $display_name = str_replace('_', ' ', $filename);
                                echo '<div class="certificate-container" style="background: rgba(22,27,34,0.6); border: 1px solid var(--glass-border); padding: 15px; border-radius: var(--radius-sm); min-width: 220px; text-align: center; backdrop-filter: blur(10px);">';
                                echo '<div style="font-weight: 600; margin-bottom: 10px; color: var(--accent-color); font-size: 14px;">' . htmlspecialchars($display_name) . '</div>';
                                echo '<a href="' . $certificate . '" download>';
                                echo '<img src="certificate-template.jpg" style="max-width: 140px; border-radius: var(--radius-sm); border: 1px solid var(--glass-border); margin-bottom: 10px;" alt="Certificate Template">';
                                echo '</a>';
                                echo '<div>';
                                echo '<a href="' . $certificate . '" download class="btn btn-default btn-xs" style="padding: 5px 15px !important; font-size: 12px; font-weight: 600;">Download PDF</a>';
                                echo '</div>';
                                echo '</div>';
                            }
                        } else {
                            echo '<p class="text-muted text-center" style="width: 100%;">No generated certificates available. Please upload a file to generate.</p>';
                        }
                        ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Use relative path to footer.php since we are in certificate/ subfolder -->
    <?php require '../utils/footer.php'; ?>
</body>
</html>
