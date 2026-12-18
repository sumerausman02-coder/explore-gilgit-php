<?php

    $title = "contact - Explore Gilgit | Discover the North";
    require_once("./includes/header.php");
    // Database connection
    $host = "localhost";
    $username = "root";
    $password = "";
    $database = "exp_gilgit";

    $connection = new mysqli($host, $username, $password, $database);

    if($connection) {

   
        
        if($_POST){
            $fullname = ($_POST['fullname']);
            $email = $_POST['email'];
            $phone = $_POST['phone'];
            $travel_date = $_POST['travel_date'];
            $place = $_POST['place'];
            $group_size = $_POST['group_size'];
            $message = $_POST['message'];

           $sql = "INSERT INTO contact (fullname, email, phone, travel_date, place_of_interest, group_size, message) VALUES ('$fullname', '$email', '$phone', '$travel_date', '$place', $group_size, '$message')";

           if ($connection->query($sql) === TRUE) {
             echo "New record created successfully";
            } else {
                echo "Error: " . $sql . "<br>" . $conn->error;
            }

            $connection->close();


            header("Location: thank-you.php?fullname=" . urlencode($fullname));
            exit;
        }

    }



?>

 <!-- NAVIGATION -->
    <header class="white-navbar">
        <nav class="navbar navbar-expand-lg">
            <div class="container">

                <a class="navbar-brand" href="index.php">
                    <img src="images/logo-mountain.svg" alt="Explore Gilgit Logo">
                    <span>Explore Gilgit</span>
                </a>

                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainMenu"
                    aria-controls="mainMenu" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>

                <div class="collapse navbar-collapse" id="mainMenu">
                    <ul class="navbar-nav ms-auto align-items-lg-center">
                        <li class="nav-item">
                            <a class="nav-link active" href="index.php">Home</a>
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
                    </ul>

                    <a href="plan.php" class="btn btn-plan ms-lg-3">
                        Plan your trip
                    </a>
                </div>

            </div>
        </nav>
    </header>


 <!-- Contact Section -->
    <main class="contact-section">
        <div class="container">
            <div class="row g-5">

                <!-- Left Column -->
                <div class="col-lg-5">

                    <p class="section-label">CONTACT</p>

                    <h1>Ask us about your trip</h1>

                    <p class="contact-intro">
                        Tell us when you want to travel and what you'd love to see.
                        We'll reply with ideas for your route.
                    </p>

                    <!-- Location -->
                    <div class="contact-info-card">
                        <i class="bi bi-geo-alt"></i>
                        <div>
                            <span>Location</span>
                            <strong>Gilgit, Gilgit-Baltistan</strong>
                        </div>
                    </div>

                    <!-- Email -->
                    <div class="contact-info-card">
                        <i class="bi bi-envelope"></i>
                        <div>
                            <span>Email</span>
                            <strong>[YOUR EMAIL]</strong>
                        </div>
                    </div>

                    <!-- Phone -->
                    <div class="contact-info-card">
                        <i class="bi bi-telephone"></i>
                        <div>
                            <span>Phone</span>
                            <strong>[YOUR PHONE]</strong>
                        </div>
                    </div>

                    <!-- Contact Image -->
                    <div class="contact-image">
                        <img src="images/passu-cones.jpg" alt="Passu Cones">
                    </div>

                    <p class="image-caption">
                        Passu Cones · Photo: atp.com.pk
                    </p>

                </div>

                <!-- Right Column: Enquiry Form -->
                <div class="col-lg-7">

                    <div class="contact-form-card">

                        <h2>Trip enquiry</h2>

                       
                        <form id="contactForm" method="POST">

                            <div class="row g-3">

                                <div class="col-md-6">
                                    <label class="form-label">Your name</label>
                                    <input type="text" name="fullname" class="form-control"
                                        placeholder="Full name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Email</label>
                                    <input type="email" name="email" class="form-control"
                                        placeholder="you@example.com" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Phone</label>
                                    <input type="tel" name="phone" class="form-control"
                                        placeholder="03xx xxxxxxx" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Travel date</label>
                                    <input type="date" name="travel_date" class="form-control" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Place of interest</label>
                                    <select name="place" class="form-select" required>
                                        <option value="">Choose a place</option>
                                        <option value="Naltar Valley">Naltar Valley</option>
                                        <option value="Hunza Valley">Hunza Valley</option>
                                        <option value="Passu Cones">Passu Cones</option>
                                        <option value="Baltit Fort">Baltit Fort</option>
                                        <option value="Gupis Valley">Gupis Valley</option>
                                        <option value="Other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label">Group size</label>
                                    <input type="number" name="group_size" class="form-control"
                                        min="1" value="2" required>
                                </div>

                                <div class="col-12">
                                    <label class="form-label">Message</label>
                                    <textarea name="message" class="form-control" rows="4"
                                        placeholder="Tell us what you'd like to see and do..."></textarea>
                                </div>

                                <div class="col-12">
                                    <button type="submit" class="contact-submit">
                                        Send enquiry
                                    </button>
                                </div>

                            </div>

                        </form>


                    </div>

                </div>

            </div>
        </div>
    </main>


  
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    <?php require_once("./includes/footer.php"); ?>

</body>

</html>