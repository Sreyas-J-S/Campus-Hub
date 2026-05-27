<?php
include_once 'classes/db1.php';
$result = mysqli_query($conn,"SELECT * FROM student_coordinator s ,events e where e.event_id= s.event_id");
?>
<!DOCTYPE html>
<html>

<head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>YCET</title>
        <title></title>
        <?php require 'utils/styles.php'; ?><!--css links. file found in utils folder-->
        
    </head>

<body>
    <?php include 'utils/adminHeader.php'; ?>
    
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-10 col-md-offset-1">
                    <div class="glass-card">
                        <h1 class="section-title">Student Co-ordinator Details</h1>
                        <hr>
                        
                        <?php if (mysqli_num_rows($result) > 0) { ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Name</th>
                                        <th>Phone</th>
                                        <th>Event Name</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php
                                    while($row = mysqli_fetch_array($result)) {
                                        echo '<tr>';
                                        echo '<td>' . htmlspecialchars($row["st_name"]) . '</td>';
                                        echo '<td>' . htmlspecialchars($row["phone"] ? $row["phone"] : "N/A") . '</td>';
                                        echo '<td>' . htmlspecialchars($row["event_title"]) . '</td>';
                                        echo '<td><a href="updateStudent.php?id='.$row['event_id'].'" class="btn btn-default btn-xs"><span class="glyphicon glyphicon-edit"></span> Update</a></td>';
                                        echo '</tr>';
                                    }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                        <?php } else { ?>
                        <p class="text-warning">No coordinators found.</p>
                        <?php } ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php require 'utils/footer.php'; ?>
</body>
</html>