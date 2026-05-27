<div class="row" style="margin-bottom: 50px;">
    <div class="col-md-6">
        <img src="<?php echo htmlspecialchars($row['img_link']); ?>" class="img-responsive" alt="<?php echo htmlspecialchars($row['event_title']); ?>">
    </div>
    <div class="col-md-6">
        <div class="subcontent">
            <h1><?php echo htmlspecialchars($row['event_title']); ?></h1>
            <p style="font-size: 16px; margin-top: 15px;">
                <strong>Date:</strong> <?php echo htmlspecialchars($row['Date']); ?><br>
                <strong>Time:</strong> <?php echo htmlspecialchars($row['time']); ?><br>
                <strong>Location:</strong> <?php echo htmlspecialchars($row['location']); ?><br>
                <strong>Student Co-ordinator:</strong> <?php echo htmlspecialchars($row['st_name']); ?><br>
                <strong>Staff Co-ordinator:</strong> <?php echo htmlspecialchars($row['name']); ?><br>
                <strong>Price:</strong> ₹<?php echo htmlspecialchars($row['event_price']); ?><br>
                <strong>Description:</strong> <?php echo htmlspecialchars($row['event_description']); ?>
            </p>
            <a class="btn btn-default" href="registertodb.php">
                <span class="glyphicon glyphicon-circle-arrow-right"></span> Register
            </a>
        </div>
    </div>
</div>