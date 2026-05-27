<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - Register</title>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
<?php require 'utils/header.php'; ?>
<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="glass-card">
                    <h2 class="text-center" style="margin-bottom: 30px;">Participant Registration</h2>
                    <form method="POST">
                        <div class="form-group">
                            <label>Register No / USN:</label>
                            <input type="text" name="usn" class="form-control" placeholder="10-digit Registration Number" required>
                        </div>

                        <div class="form-group">
                            <label>Student Name:</label>
                            <input type="text" name="name" class="form-control" placeholder="Your Full Name" required>
                        </div>

                        <div class="form-group">
                            <label>Branch:</label>
                            <input type="text" name="branch" class="form-control" placeholder="e.g. CSE, ECE" required>
                        </div>

                        <div class="form-group">
                            <label>Semester:</label>
                            <input type="text" name="sem" class="form-control" placeholder="e.g. 5, 6" required>
                        </div>

                        <div class="form-group">
                            <label>Email:</label>
                            <input type="text" name="email" class="form-control" placeholder="example@gmail.com" required>
                        </div>

                        <div class="form-group">
                            <label>Phone:</label>
                            <input type="text" name="phone" class="form-control" placeholder="10-digit Mobile Number" required>
                        </div>

                        <div class="form-group">
                            <label>College:</label>
                            <input type="text" name="college" class="form-control" placeholder="College Name" required>
                        </div>
                        
                        <input type="hidden" name="reg_password" value="">

                        <div class="text-center">
                            <button type="submit" name="update" class="btn btn-default" style="width: 100%; margin-top: 15px;">Submit</button>
                        </div>
                        <br>
                        <div class="text-center">
                            <a href="usn.php">Already registered? Check status here</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>



<?php

if (isset($_POST["update"])) {
    $usn = $_POST["usn"];
    $name = $_POST["name"];
    $reg_password = $_POST["reg_password"];
    $branch = $_POST["branch"];
    $sem = $_POST["sem"];
    $email = $_POST["email"];
    $phone = $_POST["phone"];
    $college = $_POST["college"];

    if (!empty($usn) || !empty($name) || !empty($reg_password) || !empty($branch) || !empty($sem) || !empty($email) || !empty($phone) || !empty($college)) {

        include 'classes/db1.php';
        
        // Validate USN (Register No)
        if(strlen($usn) != 10) {
            echo "<script>
                    alert('Register No (USN) must be 10 digits');
                    window.location.href='register.php';
                  </script>";
            exit(); // Stop further execution
        }

        // Validate phone number
        if(strlen($phone) != 10 || !ctype_digit($phone)) {
            echo "<script>
                    alert('Phone number must be 10 digits and contain only numbers');
                    window.location.href='register.php';
                  </script>";
            exit(); // Stop further execution
        }

        // Validate email
        if (!preg_match('/@(gmail|yahoo)\.com$/', $email)) {
            echo "<script>
                    alert('Please enter a valid Email address');
                    window.location.href='register.php';
                  </script>";
            exit(); // Stop further execution
        }
        
        $INSERT = "INSERT INTO participent (usn,name,reg_password,branch,sem,email,phone,college) VALUES('$usn','$name','$reg_password','$branch',$sem,'$email','$phone','$college')";

        if ($conn->query($INSERT) === True) {
            echo "<script>
                    alert('Registered Successfully!');
                    window.location.href='usn.php';
                    </script>";
        } else {
            echo "<script>
                    alert(' Already registered this usn');
                    window.location.href='usn.php';
                    </script>";
        }

        $conn->close();

    } else {
        echo "<script>
            alert('All fields are required');
            window.location.href='register.php';
                    </script>";
    }
}

?>
</body>
</html>
