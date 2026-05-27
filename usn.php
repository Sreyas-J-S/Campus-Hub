<!DOCTYPE html>
<html>
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
    <title>Campus Hub - Registration Status</title>
    <?php require 'utils/styles.php'; ?>

    <script>
        function validateForm() {
            var regNo = document.getElementById("usn").value;
            if (regNo.trim() == "") {
                alert("Please enter your Registration No.");
                return false;
            }
        }
    </script>
</head>
<body>
<?php require 'utils/header.php'; ?>

<div class="content">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="glass-card">
                    <h2 class="text-center" style="margin-bottom: 30px;">Check Registration Status</h2>
                    <form action="RegisteredEvents.php" method="POST" onsubmit="return validateForm();">
                        <div class="form-group">
                            <label for="usn">Enter Registration No / USN:</label>
                            <input type="text" id="usn" name="usn" class="form-control" placeholder="10-digit Registration Number">
                        </div>

                        <div class="text-center">
                            <button type="submit" class="btn btn-default" style="width: 100%; margin-top: 15px;">Search Status</button>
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