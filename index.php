<!DOCTYPE html>
<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
        <title>Campus Hub - Home</title>
        <?php require 'utils/styles.php';?>
    </head>
    <body>
        <?php require 'utils/header.php'; ?>
        
        <div class="content">
            <div class="container">
                <div class="row">
                    <div class="col-md-12 text-center">
                        <h1 class="section-title" style="margin-bottom: 50px;">
                            Register for Your <strong style="color: var(--accent-color);">Favorite Events</strong>
                        </h1>
                    </div>
                </div>
            </div>

            <!-- Technical Events -->
            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <img src="images/technical.jpg" class="img-responsive">
                        </div>
                        <div class="col-md-6">
                            <div class="subcontent">
                                <h1>Technical Events</h1>
                                <p>Embrace your technical skills by participating in our wide range of technical challenges, from coding marathons to engineering showcases.</p>
                                <a class="btn btn-default" href="viewEvent.php?id=1">
                                    <span class="glyphicon glyphicon-circle-arrow-right"></span> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <hr>

            <!-- Gaming Events -->
            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <div class="subcontent">
                                <h1>Gaming Events</h1>
                                <p>Showcase your reflexes and strategy. Compete in our diverse gaming tournaments and claim your victory!</p>
                                <a class="btn btn-default" href="viewEvent.php?id=2">
                                    <span class="glyphicon glyphicon-circle-arrow-right"></span> View Details
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="images/gaming.jpg" class="img-responsive">
                        </div>
                    </div>
                </section>
            </div>

            <hr>

            <!-- On-Stage Events -->
            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <img src="images/onstage.jpg" class="img-responsive">
                        </div>
                        <div class="col-md-6">
                            <div class="subcontent">
                                <h1>On-Stage Events</h1>
                                <p>Step into the spotlight! Express your confidence and talent through dance, music, and performance arts.</p>
                                <a class="btn btn-default" href="viewEvent.php?id=3">
                                    <span class="glyphicon glyphicon-circle-arrow-right"></span> View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </section>
            </div>

            <hr>

            <!-- Off-Stage Events -->
            <div class="row">
                <section>
                    <div class="container">
                        <div class="col-md-6">
                            <div class="subcontent">
                                <h1>Off-Stage Events</h1>
                                <p>Unleash your creativity behind the scenes. Participate in literature, painting, and other creative arts.</p>
                                <a class="btn btn-default" href="viewEvent.php?id=4">
                                    <span class="glyphicon glyphicon-circle-arrow-right"></span> View Details
                                </a>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <img src="images/offstage.jpg" class="img-responsive">
                        </div>
                    </div>
                </section>
            </div>
        </div>
  
        <?php require 'utils/footer.php'; ?>
    </body>
</html>