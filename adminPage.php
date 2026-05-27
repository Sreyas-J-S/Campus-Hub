<?php
include_once 'classes/db1.php';
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login_form.php");
    exit();
}
$result = mysqli_query($conn,"SELECT * FROM staff_coordinator s ,event_info ef ,student_coordinator st,events e where e.event_id= ef.event_id and e.event_id= s.event_id and e.event_id= st.event_id");
?>


<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - Admin Dashboard</title>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
    <?php include 'utils/adminHeader.php'; ?>
     
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <div class="glass-card">
                        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                            <h1 class="section-title" style="margin: 0;">Event Details</h1>
                            <a class="btn btn-default" href="createEventForm.php"><span class="glyphicon glyphicon-plus"></span> Create Event</a>
                        </div>
                        <hr>
                        
                        <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Description</th>
                                        <th>Participants</th>
                                        <th>Price</th>
                                        <th>Student Coordinator</th>
                                        <th>Staff Coordinator</th>
                                        <th>Date</th>
                                        <th>Time</th>
                                        <th>Location</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while($row = mysqli_fetch_array($result)){
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row['event_title']) . '</td>'; 
                                        echo '<td>' . htmlspecialchars($row['event_description']) . '</td>'; 
                                        echo '<td>' . htmlspecialchars($row['participents']) . '</td>';
                                        echo '<td>₹' . htmlspecialchars($row['event_price']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['st_name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['name']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['Date']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['time']) . '</td>';
                                        echo '<td>' . htmlspecialchars($row['location']) . '</td>';
                                        echo '<td>';
                                        echo '<a href="deleteEvent.php?id='.$row['event_id'].'" class="btn btn-danger btn-xs" onclick="return confirm(\'Are you sure you want to delete this event?\')"><span class="glyphicon glyphicon-trash"></span> Delete</a>';
                                        echo '</td>';
                                        echo '</tr>';  
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <?php } else { ?>
                        <p class="text-warning">No events found.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require 'utils/footer.php'; ?>
</body>
</html>
