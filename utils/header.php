<?php
$current_page = basename($_SERVER['PHP_SELF']);
$show_hero = ($current_page == 'index.php');
?>
<header class="<?php echo $show_hero ? 'bgImage' : 'nav-only'; ?>"> 
    <nav class="navbar">
        <div class="container navbar-flex-container">
            <div class="brand-logo">
                <a href="index.php">
                   <h2>CAMPUS HUB</h2>
                </a>
            </div>
            <ul class="nav-links">
                <li class="<?php echo ($current_page == 'index.php') ? 'active' : ''; ?>"><a href="index.php">Home</a></li>
                <li class="<?php echo ($current_page == 'register.php') ? 'active' : ''; ?>"><a href="register.php">Register</a></li>
                <li class="<?php echo ($current_page == 'contact.php') ? 'active' : ''; ?>"><a href="contact.php">Contact Us</a></li>
                <li class="<?php echo ($current_page == 'aboutus.php') ? 'active' : ''; ?>"><a href="aboutus.php">Alerts</a></li>
                <li class="btnlogout"><a class="btn" href="login_form.php">Login <span class="glyphicon glyphicon-log-in"></span></a></li>
            </ul>
        </div>
    </nav>
    <?php if ($show_hero): ?>
    <div class="col-md-12">
        <div class="container">
            <div class="jumbotron">
                <h1><strong>Explore</strong><br>Your Favorite Events</h1>
                <p>Discover and register for the best campus activities</p>
                <br>
            </div>
        </div>
    </div>
    <?php endif; ?>
</header>