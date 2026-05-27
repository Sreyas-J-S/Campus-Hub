<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>YCET</title>
        <title></title>
        <?php require 'utils/styles.php'; ?><!--css links. file found in utils folder-->
        
    </head>
    <body>
    <?php require 'utils/adminHeader.php'; ?>
    
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-8 col-md-offset-2">
                    <div class="glass-card">
                        <h2 class="text-center" style="margin-bottom: 30px;">Create Event</h2>
                        <hr>
                        <form method="POST">
                            <div class="form-group">
                                <label>Event No / ID:</label>
                                <input type="number" name="event_id" required class="form-control" placeholder="Unique Numeric ID">
                            </div>
                            
                            <div class="form-group">
                                <label>Event Name:</label>
                                <input type="text" name="event_title" required class="form-control" placeholder="e.g. Codeathon">
                            </div>

                            <div class="form-group">
                                <label>Event Description:</label>
                                <textarea name="event_description" required class="form-control" rows="6" placeholder="Describe the event rules, guidelines..."></textarea>
                            </div>

                            <div class="form-group">
                                <label>Event Price (₹):</label>
                                <input type="number" name="event_price" required class="form-control" placeholder="Registration Fee in INR">
                            </div>

                            <div class="form-group">
                                <label>Upload Path to Image:</label>
                                <input type="text" name="img_link" required class="form-control" placeholder="e.g. images/coding.jpg">
                            </div>

                            <div class="form-group">
                                <label>Event Category / Type ID:</label>
                                <select name="type_id" required class="form-control">
                                    <option value="1">1 - Technical events</option>
                                    <option value="2">2 - Gaming events</option>
                                    <option value="3">3 - On-stage events</option>
                                    <option value="4">4 - Off-stage events</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label>Event Date:</label>
                                <input type="date" name="Date" required class="form-control">
                            </div>

                            <div class="form-group">
                                <label>Event Time:</label>
                                <input type="text" name="time" required class="form-control" placeholder="e.g. 10:00 AM">
                            </div>

                            <div class="form-group">
                                <label>Event Location:</label>
                                <input type="text" name="location" required class="form-control" placeholder="e.g. Lab 3, Seminar Hall">
                            </div>

                            <div class="form-group">
                                <label>Staff Co-ordinator Name:</label>
                                <input type="text" name="sname" required class="form-control" placeholder="Coordinator Name">
                            </div>

                            <div class="form-group">
                                <label>Student Co-ordinator Name:</label>
                                <input type="text" name="st_name" required class="form-control" placeholder="Coordinator Name">
                            </div>

                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 30px;">
                                <a class="btn btn-default" href="adminPage.php">
                                    <span class="glyphicon glyphicon-circle-arrow-left"></span> Back
                                </a>
                                <button type="submit" name="update" class="btn btn-default">
                                    Create Event <span class="glyphicon glyphicon-send"></span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php require 'utils/footer.php'; ?>
</body>
</html>

<?php

  if (isset($_POST["update"]))
  {
  $event_id=$_POST["event_id"];
    $event_title=$_POST["event_title"];
    $event_description=$_POST["event_description"];
    $event_price=$_POST["event_price"];

    $img_link=$_POST["img_link"];
    $type_id=$_POST["type_id"];
    $name=$_POST["sname"];
    $st_name=$_POST["st_name"];
    $Date=$_POST["Date"];
    $time=$_POST["time"];
    $location=$_POST["location"];
    if(!empty($event_id) || !empty($event_title) || !empty($event_description) || !empty($event_price) || !empty($participents) || !empty($img_link) || !empty($type_id) )

    {
      include 'classes/db1.php';
   
        $INSERT="INSERT INTO events(event_id,event_title,event_description,event_price,img_link,type_id) VALUES($event_id,'$event_title','$event_description', $event_price,'$img_link',$type_id);";

            $INSERT.= "INSERT INTO event_info (event_id,Date,time,location) Values ($event_id,'$Date','$time','$location');";
            $INSERT.="INSERT into student_coordinator(sid,st_name,phone,event_id)  values($event_id,'$st_name',NULL,$event_id);";
            $INSERT.="INSERT into staff_coordinator(stid,name,phone,event_id)  values($event_id,'$name',NULL,$event_id)";

        if($conn->multi_query($INSERT)===True){
          echo "<script>
          alert('Event Inserted Successfully!');
          window.location.href='adminPage.php';
          </script>";
        }
        else
        {
          echo"<script>
          alert('Event already exsists!');
          window.location.href='createEventForm.php';
          </script>";
        }
     
        $conn->close();
      
    }
    else
    {
      echo"<script>
      alert('All fields are required');
      window.location.href='createEventForm1.php';
      </script>";
    }
  }
?>