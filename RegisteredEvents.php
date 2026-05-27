<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - Registered Events</title>
    <?php require_once 'utils/styles.php'; ?>
</head>
<body>
<?php
require_once 'utils/header.php';

// Check if the form has been submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $usn = $_POST['usn'];

    include_once 'classes/db1.php';

    $stmt = $conn->prepare("SELECT * FROM registered r, staff_coordinator s, event_info ef, student_coordinator st, events e WHERE e.event_id = ef.event_id AND e.event_id = s.event_id AND e.event_id = st.event_id AND r.usn = ? AND r.event_id = e.event_id");
    $stmt->bind_param("s", $usn);
    $stmt->execute();
    $result = $stmt->get_result();
?>
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-12">
                <div class="glass-card">
                    <h1 class="section-title">Registered Events for USN: <?php echo htmlspecialchars($usn); ?></h1>
                    <hr>
                    
                    <?php if (mysqli_num_rows($result) > 0) { ?>
                    <div class="table-responsive">
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>Event Name</th>
                                    <th>Student Coordinator</th>
                                    <th>Staff Coordinator</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Location</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    while ($row = mysqli_fetch_array($result)) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['event_title']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['st_name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['Date']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['time']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['location']) . '</td>';
                                        echo '</tr>';
                                    }
                                ?>
                            </tbody>
                        </table>
                    </div>
                    <?php } else { ?>
                    <p class="text-warning">Not yet registered for any events.</p>
                    <?php } ?>
                </div>

                <div class="glass-card" style="margin-top: 30px;">
                    <h2 class="section-title">Participated Events Results</h2>
                    <hr>
                    <div style="background: rgba(0,0,0,0.2); padding: 20px; border-radius: var(--radius-sm); font-family: monospace; color: #00f2ea;">
                        <?php
                        $winners_file = 'winners.txt';
                        if (file_exists($winners_file)) {
                            $winners_content = file_get_contents($winners_file);
                            echo nl2br(htmlspecialchars($winners_content));
                        } else {
                            echo 'Winners details not published yet.';
                        }
                        ?>
                    </div>
                    <br>
                    <div class="text-right">
                        <a href="certificate/download_certificate.php?usn=<?php echo urlencode($usn); ?>" class="btn btn-default">Download Certificate</a>
                    </div>
                </div>

                <div class="text-center" style="margin-top: 30px; margin-bottom: 30px;">
                    <a href="index.php" class="btn btn-default btn-lg">Register More Events</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
} else {
    // Redirect if no POST submission
    echo "<script>window.location.href='usn.php';</script>";
}
?>

<?php require_once 'utils/footer.php'; ?>
</body>
</html>
