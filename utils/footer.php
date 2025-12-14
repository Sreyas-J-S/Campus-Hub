<footer>
    <div class="container">
        <div class="row">
            <section class="col-md-4 footer-section">
                <h4>Contact Info</h4>
                <p>
                    <strong>CAMPUS HUB</strong><br>
                    Younus College of Engg. & Technology<br>
                    Vadakkevila PO, Kollam Dist<br>
                    Kerala, India - 691010
                </p>
            </section>
            <section class="col-md-4 footer-section">
                <!-- Spacing / Logo could go here -->
            </section>
            <section class="col-md-4 footer-section">
                <h4>Follow Us</h4>
                <div class="social-links">
                    <a href="https://www.facebook.com/ycetkollam10/"><img src="images/facebook.png" width="40" alt="Facebook"></a>
                    <a href="https://www.instagram.com/younus_college_of_engineering/"><img src="images/instagram.png" width="40" alt="Instagram"></a>
                    <a href="https://www.youtube.com/channel/UCPOxd7Y-RTM4Ye2-aREjIcA"><img src="images/youtube.png" width="40" alt="YouTube"></a>
                </div>

                <div class="feedback-form">
                    <h4>Feedback</h4>
                    <form method="post" action="" onsubmit="return validateForm()">
                        <div class="form-group">
                            <input type="text" id="registerno" name="registerno" class="form-control" placeholder="Reg No (10 digits)" required>
                        </div>
                        <div class="form-group">
                            <textarea id="feedback" name="feedback" class="form-control" rows="3" placeholder="Your feedback..." required></textarea>
                        </div>
                        <button type="submit" class="btn btn-default btn-sm">Submit Feedback</button>
                    </form>
                </div>

                <?php
                if ($_SERVER["REQUEST_METHOD"] == "POST") {
                    $registerno = $_POST['registerno'];
                    $feedback = $_POST['feedback'];

                    if (!empty($feedback)) {
                        include 'classes/db1.php';
                        $sql = "INSERT INTO feedback (registerno, feedback) VALUES (?, ?)";
                        $stmt = $conn->prepare($sql);
                        $stmt->bind_param("ss", $registerno, $feedback);
                        if ($stmt->execute()) {
                            echo "<script>alert('Feedback submitted successfully!');</script>";
                        } else {
                            // echo "<p>Error: " . $stmt->error . "</p>";
                        }
                        $stmt->close();
                        $conn->close();
                    }
                }
                ?>
                <script>
                    function validateForm() {
                        var registerNo = document.getElementById("registerno").value;
                        if (registerNo.length !== 10) {
                            alert("Registration number should be 10 digits long.");
                            return false;
                        }
                        return true;
                    }
                </script>
            </section>
        </div>
    </div>
</footer>
