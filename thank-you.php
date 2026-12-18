<?php

$fullname="";
if($_GET){
    $fullname = $_GET['fullname'];
}

?>



<?php 
$title = "Explore Gilgit | Discover the North";
require_once("./includes/header.php"); 
?>

<body>

    <!-- Navigation -->
    <header class="white-navbar">
        <nav class="navbar navbar-expand-lg">
            <div class="container">

                <a class="navbar-brand" href="index.php">
                    <img src="images/logo-mountain.svg" alt="Explore Gilgit">
                    <span>Explore Gilgit</span>
                </a>

                <button class="navbar-toggler" type="button"
                    data-bs-toggle="collapse" data-bs-target="#mainNav">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainNav">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link" href="index.php">Home</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="places.php">Places</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="plan.php">Plan a trip</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="contact.php">Contact</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link nav-cta" href="plan.php">Plan your trip</a>
                        </li>
                    </ul>
                </div>

            </div>
        </nav>
    </header>

    <!-- Thank You Content -->
    <main class="thank-you-page">
        <div class="container">
            <div class="row g-5 align-items-start">

                <!-- Left Column -->
                <div class="col-lg-5">
                    <p class="section-label">CONTACT</p>

                    <h1 class="thank-you-heading">
                        Ask us about your trip
                    </h1>

                    <p class="contact-intro">
                        Tell us when you want to travel and what you'd love to see.
                        We'll reply with ideas for your route.
                    </p>

                    <div class="contact-info-card">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <small>Location</small>
                            <strong>Gilgit, Gilgit-Baltistan</strong>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <i class="bi bi-envelope"></i>
                        <div>
                            <small>Email</small>
                            <strong>
    <a href="mailto:exploregilgit@gmail.com">exploregilgit@gmail.com</a>
</strong>
                        </div>
                    </div>

                    <div class="contact-info-card">
                        <i class="bi bi-telephone"></i>
                        <div>
                            <small>Phone</small>
                            <strong>
    <a href="tel:00923456789">00923456789</a>
</strong>
                        </div>
                    </div>

                    <figure class="thank-you-image">
                        <img src="images/passu-cones.jpg" alt="Passu Cones">
                        <figcaption>Passu Cones · Photo: atp.com.pk</figcaption>
                    </figure>
                </div>

                <!-- Right Column -->
                <div class="col-lg-7">
                    <div class="success-card">

                        <i class="bi bi-check-circle success-icon"></i>

                        <h2>Thank you <?php  echo $fullname;   ?>!</h2>

                        <p>
                            Your enquiry has been sent. We'll get back to you
                            within two working days.
                        </p>

                        <a href="contact.php" class="btn-another">
                            Send another enquiry
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <!-- Footer -->
  <?php require_once("./includes/footer.php"); ?>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
