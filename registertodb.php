<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - Event Registration</title>
    <?php require 'utils/styles.php'; ?>
</head>
<body>
    <?php require 'utils/header.php'; ?>
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-6 col-md-offset-3">
                    <div class="glass-card">
                        <h2 class="text-center" style="margin-bottom: 30px;">Event Registration</h2>
                        <form method="POST">
                            <div class="form-group">
                                <label>Register No / USN:</label>
                                <input type="text" name="usn" class="form-control" placeholder="10-digit Registration Number" required>
                            </div>

                            <div class="form-group">
                                <label>Select Event:</label>
                                <select name="event_id" class="form-control" required>
                                    <option value="1">Event 1 - CryptoHunt</option>
                                    <option value="2">Event 2 - Search-it</option>
                                    <option value="3">Event 3 - Technical Quiz</option>
                                    <option value="4">Event 4 - Competitive coding</option>
                                    <option value="5">Event 5 - Pubg</option>
                                    <option value="6">Event 6 - Counter-strike</option>
                                    <option value="7">Event 7 - Fashion-show</option>
                                    <option value="8">Event 8 - Dance</option>
                                    <option value="9">Event 9 - Singing</option>
                                    <option value="10">Event 10 - Svit-Idol</option>
                                    <option value="11">Event 11 - Cooking without fire</option>
                                    <option value="12">Event 12 - Short-Movie</option>  
                                </select>
                            </div>

                            <div class="text-center">
                                <button type="submit" name="register" class="btn btn-default" style="width: 100%; margin-top: 15px;">Register for Event</button>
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
    <?php require 'utils/footer.php'; ?>
</body>
</html>

<?php
if (isset($_POST["register"])) {
    $usn = $_POST["usn"];
    $event_id = $_POST["event_id"];

    if (!empty($usn)) {
        include 'classes/db1.php';

        // Check if already registered
        $check = $conn->prepare("SELECT * FROM registered WHERE usn = ? AND event_id = ?");
        $check->bind_param("ss", $usn, $event_id);
        $check->execute();
        $result = $check->get_result();

        if ($result->num_rows == 0) {
            // Insert data into registered table
            $INSERT = $conn->prepare("INSERT INTO registered (usn, event_id) VALUES (?, ?)");
            $INSERT->bind_param("si", $usn, $event_id);

            if ($INSERT->execute()) {
                echo "<script>
                    alert('Registered Successfully for the event!');
                    window.location.href='usn.php';
                    </script>";
            } else {
                echo "<script>
                    alert('Error registering');
                    window.location.href='usn.php';
                    </script>";
            }
            $INSERT->close();
        } else {
            echo "<script>
                alert('Already registered for this event');
                window.location.href='usn.php';
                </script>";
        }
        $check->close();
        $conn->close();
    } else {
        echo "<script>
            alert('Register No (usn) is required');
            window.location.href='register.php';
            </script>";
    }
}
?>