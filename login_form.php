<?php
include_once 'classes/db1.php';
session_start();

// Auto-setup: Create admin table if it doesn't exist (For mini-project convenience)
$checkTable = $conn->query("SHOW TABLES LIKE 'admin'");
if ($checkTable->num_rows == 0) {
    // Create table
    $createTable = "CREATE TABLE admin (
        id INT AUTO_INCREMENT PRIMARY KEY,
        name VARCHAR(50) NOT NULL UNIQUE,
        password VARCHAR(255) NOT NULL
    )";
    $conn->query($createTable);
    
    // Insert default admin user
    $defaultPass = password_hash('admin', PASSWORD_DEFAULT);
    $conn->query("INSERT INTO admin (name, password) VALUES ('admin', '$defaultPass')");
}
?>
<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.01 Transitional//EN">
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>YCET</title>
        <style>
            span.error{
                color: red;
            }            
        </style>  
        <?php require 'utils/styles.php'; ?><!--css links. file found in utils folder-->
    </head>
    <body>
        <?php require 'utils/header.php'; ?><!--header content. file found in utils folder-->
        <div class = "content"><!--body content holder-->
            <div class = "container">
                <div class ="col-md-6 col-md-offset-3">
                    <?php
                    if (isset($_POST["update"])) {
                        $myusername = $_POST['name'];
                        $mypassword = $_POST['password'];

                        // Secure Login Logic with Prepared Statement
                        $stmt = $conn->prepare("SELECT * FROM admin WHERE name = ?");
                        $stmt->bind_param("s", $myusername);
                        $stmt->execute();
                        $result = $stmt->get_result();

                        if ($result->num_rows > 0) {
                            $row = $result->fetch_assoc();
                            if (password_verify($mypassword, $row['password'])) {
                                $_SESSION['admin'] = $myusername;
                                echo "<script>
                                alert('Login Successfull');
                                window.location.href='adminPage.php';
                                </script>";
                            } else {
                                echo "<script>alert('Invalid Password');</script>";
                            }
                        } else {
                            echo "<script>alert('Invalid Username');</script>";
                        }
                        $stmt->close();
                    }
                    ?>
                    <form method="POST"><!--form-->
                        <label>UserName:</label><br>
                        <input type="text" name="name" class="form-control" required><br>
                        
                        <label>Password</label><br>
                        <input type="password" name="password" class="form-control" required><br>
                        <button type = "submit" name="update" class = "btn btn-default">Login</button>
                    </form>
                </div><!--col md 6 div-->
            </div><!--container div-->
        </div><!--content div-->
    </body>
</html>
