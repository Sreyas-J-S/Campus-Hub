
    <?php include 'classes/db1.php';
    $id=$_GET['id'];
?>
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
                <div class="col-md-6 col-md-offset-3">
                    <div class="glass-card">
                        <h2 class="text-center" style="margin-bottom: 30px;">Update Student Co-ordinator</h2>
                        <hr>
                        <form method="POST">
                            <div class="form-group">
                                <label>Student Coordinator Name</label>
                                <input type="text" name="st_name" required class="form-control" placeholder="Full Name">
                            </div>
                            <div class="form-group">
                                <label>Student Coordinator Phone</label>
                                <input type="text" name="phone" required class="form-control" placeholder="10-digit Phone Number">
                            </div>
                            <div style="display: flex; justify-content: space-between; align-items: center; margin-top: 25px;">
                                <a href="Stu_cordinator.php" class="btn btn-default">
                                    <span class="glyphicon glyphicon-circle-arrow-left"></span> Back
                                </a>
                                <button type="submit" name="update" class="btn btn-default">Update</button>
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
     $name=$_POST["st_name"];
     $phone=$_POST["phone"];
     $sql="UPDATE student_coordinator set phone='$phone',st_name='$name' where sid='$id'";
     if($conn->query($sql)===true)
     {
        echo"<script>
        alert(' Updated Successfully');
        window.location.href='stu_cordinator.php';
        </script>";
     }
     else
     {
        echo"<script>
        window.location.href='updateStudent.php';
        </script>";
     }
}
?>