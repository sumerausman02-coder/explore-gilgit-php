<?php 
$title = "Explore Gilgit | Discover the North";
require_once("./includes/header.php"); 
?>

    <!-- NAVIGATION -->
    <header>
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

    <!-- HERO SECTION -->
    <section class="hero">
        <div class="container">
            <div class="hero-content">

                <p class="hero-label">GILGIT-BALTISTAN, PAKISTAN</p>

                <h1>Where the great<br>mountains meet</h1>

                <p class="hero-text">
                    Valleys, old forts and the warm hospitality of the north.
                    Start your journey in Gilgit.
                </p>

                <div class="hero-buttons">
                    <a href="places.php" class="primary-button">Explore Places</a>
                    <a href="plan.php" class="secondary-button">Plan a Trip</a>
                </div>

            </div>
        </div>
    </section>

    <!-- FEATURED PLACES -->
    <section class="featured py-5">
        <div class="container">

            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <p class="section-label mb-2">PLACES TO VISIT</p>
                    <h2 class="featured-title mb-0">Six places to start with</h2>
                </div>

                <a href="places.php" class="see-all">See all places →</a>
            </div>

            <div class="row g-4">

                <!-- NALTAR VALLEY -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card place-card h-100">
                        <img src="images/naltar-valley.jpg" class="card-img-top" alt="Naltar Valley">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span>⌖ Gilgit</span>
                                <span class="category-tag">VALLEY</span>
                            </div>
                            <h3 class="card-title">Naltar Valley</h3>
                            <p class="card-text description">Pine forests, meadows and colourful lakes in a high valley
                                above Gilgit.</p>
                            <a href="detail.php" class="view-link mt-auto">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- HUNZA VALLEY -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card place-card h-100">
                        <img src="images/hunza-valley.jpg" class="card-img-top" alt="Hunza Valley">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span>⌖ Hunza</span>
                                <span class="category-tag">VALLEY</span>
                            </div>
                            <h3 class="card-title">Hunza Valley</h3>
                            <p class="card-text description">Terraced fields, apricot blossom in spring and mountain
                                views all around.</p>
                            <a href="detail.php" class="view-link mt-auto">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- BALTIT FORT -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card place-card h-100">
                        <img src="images/baltit-fort.jpg" class="card-img-top" alt="Baltit Fort">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span>⌖ Hunza</span>
                                <span class="category-tag">HERITAGE</span>
                            </div>
                            <h3 class="card-title">Baltit Fort</h3>
                            <p class="card-text description">A centuries-old fort above Karimabad, now a museum looking
                                over Hunza.</p>
                            <a href="detail.php" class="view-link mt-auto">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- PASSU CONES -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card place-card h-100">
                        <img src="images/passu-cones.jpg" class="card-img-top" alt="Passu Cones">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span>⌖ Upper Hunza</span>
                                <span class="category-tag">VIEWPOINT</span>
                            </div>
                            <h3 class="card-title">Passu Cones</h3>
                            <p class="card-text description">The jagged Passu peaks rising above the Karakoram Highway
                                in Gojal.</p>
                            <a href="detail.php" class="view-link mt-auto">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- GUPIS VALLEY -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card place-card h-100">
                        <img src="images/gupis-valley.jpg" class="card-img-top" alt="Gupis Valley">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span>⌖ Ghizer</span>
                                <span class="category-tag">VALLEY</span>
                            </div>
                            <h3 class="card-title">Gupis Valley</h3>
                            <p class="card-text description">Turquoise rivers and green fields on the road from Gilgit
                                towards Shandur.</p>
                            <a href="detail.php" class="view-link mt-auto">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- KHARPOCHO FORT -->
                <div class="col-12 col-md-6 col-lg-4">
                    <div class="card place-card h-100">
                        <img src="images/kharpocho-fort.jpg" class="card-img-top" alt="Kharpocho Fort">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex justify-content-between mb-3">
                                <span>⌖ Skardu</span>
                                <span class="category-tag">HERITAGE</span>
                            </div>
                            <h3 class="card-title">Kharpocho Fort</h3>
                            <p class="card-text description">A hilltop fort above Skardu with wide views over the Indus
                                valley.</p>
                            <a href="detail.php" class="view-link mt-auto">View details →</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features container py-5">
        <div class="row g-4">

            <div class="col-12 col-md-4">
                <div class="feature h-100">
                    <img src="images/lake.svg" alt="Valleys and lakes" class="feature-icon">
                    <h3>Valleys and Lakes</h3>
                    <p>Meadows, rivers and forests, a short drive from the city.</p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="feature h-100">
                    <img src="images/fort.svg" alt="Forts and heritage" class="feature-icon">
                    <h3>Forts and Heritage</h3>
                    <p>Old forts and stories from centuries of mountain kingdoms.</p>
                </div>
            </div>

            <div class="col-12 col-md-4">
                <div class="feature h-100">
                    <img src="images/location-pin.svg" alt="Viewpoints" class="feature-icon">
                    <h3>Viewpoints</h3>
                    <p>Roadside views of some of the highest peaks on Earth.</p>
                </div>
            </div>

        </div>
    </section>


    <!-- TRIP BANNER -->
    <section class="trip-banner container my-5">
        <div class="trip-content">

            <div class="trip-text">
                <p class="trip-label">PLAN A TRIP</p>
                <h2>Work out your trip cost in seconds</h2>
                <p>Pick your days, group size and stay, and see an estimate straight away.</p>
            </div>

            <div class="trip-buttons">
                <a href="plan.php" class="primary-button">Open the calculator →</a>
                <a href="contact.php" class="secondary-button">Ask a question</a>
            </div>

        </div>
    </section>

<?php require_once("./includes/footer.php"); ?>



   