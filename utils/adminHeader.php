<?php
$current_page = basename($_SERVER['PHP_SELF']);
$show_hero = ($current_page == 'adminPage.php');
?>
<header class="<?php echo $show_hero ? 'bgImage' : 'nav-only'; ?>"> 
    <nav class="navbar">
        <div class="container navbar-flex-container">
            <div class="brand-logo">
                <a href="adminPage.php">
                   <h2>CAMPUS HUB <span style="font-size: 14px; font-weight: 400; vertical-align: middle; color: var(--text-muted);">Admin</span></h2>
                </a>
            </div>
            <ul class="nav-links">
                <li class="<?php echo ($current_page == 'adminPage.php') ? 'active' : ''; ?>"><a href="adminPage.php">Home</a></li>
                <li class="<?php echo ($current_page == 'Stu_cordinator.php' || $current_page == 'updateStudent.php') ? 'active' : ''; ?>"><a href="Stu_cordinator.php">Student Co-ordinator</a></li>
                <li class="<?php echo ($current_page == 'Staff_cordinator.php' || $current_page == 'updateStaff.php') ? 'active' : ''; ?>"><a href="Staff_cordinator.php">Staff Co-ordinator</a></li>
                <li class="<?php echo ($current_page == 'certificate.php') ? 'active' : ''; ?>"><a href="certificate/certificate.php">Certificates</a></li>
                <li class="<?php echo ($current_page == 'results.php') ? 'active' : ''; ?>"><a href="results.php">Results</a></li>
                <li class="btnlogout"><a class="btn" href="index.php">Logout <span class="glyphicon glyphicon-log-out"></span></a></li>
            </ul>
        </div>
    </nav>
    <?php if ($show_hero): ?>
    <div class="col-md-12">
        <div class="container">
            <div class="jumbotron">
                <h1><strong>Admin Control</strong><br>Manage Events & Staff</h1>
                <p>Add new events, allocate student & staff coordinators, and generate certificates.</p>
                <br>
            </div>
        </div>
    </div>
    <?php endif; ?>
</header>