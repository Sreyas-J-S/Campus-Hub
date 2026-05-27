<?php
require 'classes/db1.php';
$id=$_GET['id'];
$result = mysqli_query($conn,"SELECT * FROM events,event_info ef,student_coordinator s,staff_coordinator st WHERE type_id = $id and ef.event_id=events.event_id and s.event_id=events.event_id and st.event_id=events.event_id  ");
?>


<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - View Events</title>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
    <?php require 'utils/header.php'; ?>
   
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <?php
                    if (mysqli_num_rows($result) > 0) {
                        while($row = mysqli_fetch_array($result)) {
                            include 'events.php';  
                        }
                    } else {
                        echo '<div class="glass-card"><p class="text-warning">No events found in this category.</p></div>';
                    }
                    ?>
                </div>
            </div>
            
            <div class="row" style="margin-top: 20px; margin-bottom: 40px;">
                <div class="col-md-12">
                    <a class="btn btn-default" href="index.php">
                        <span class="glyphicon glyphicon-circle-arrow-left"></span> Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <?php require 'utils/footer.php'; ?>
</body>
</html>
