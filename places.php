<?php 
$title = "Places - Explore Gilgit | Discover the North";
require_once("./includes/header.php");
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




    <!-- PLACES HEADER -->
    <section class="places-page">

        <!-- HEADING BACKGROUND -->
        <div class="places-header">
            <div class="container">

                <p class="section-label">PLACES</p>

                <h1>Where will you go first?</h1>

                <p class="places-intro">
                    Valleys, forts and viewpoints across Gilgit-Baltistan,
                    all easy to reach from Gilgit city.
                </p>

            </div>
        </div>

        <!-- FILTERS AND DESTINATION CARDS CONTINUE BELOW -->
        <div class="container places-content">
            <!-- FILTER BUTTONS -->


            <div class="places-toolbar">

                <div class="filter-buttons">
                    <button class="filter-btn active">All</button>
                    <button class="filter-btn">Valleys</button>
                    <button class="filter-btn">Heritage</button>
                    <button class="filter-btn">Viewpoints</button>
                </div>

                <p class="places-count">6 places</p>

            </div>

            <!-- DESTINATION CARDS -->

            <div class="row g-4">

                <!-- NALTAR VALLEY -->
                <div class="col-12 col-md-6 col-lg-4 place-item" data-category="valleys">
                    <div class="place-card">
                        <img src="images/naltar-valley.jpg" alt="Naltar Valley">
                        <div class="card-content">
                            <div class="card-info">
                                <span>⌖ Gilgit</span>
                                <span class="category-tag">VALLEY</span>
                            </div>
                            <h3>Naltar Valley</h3>
                            <p class="description">Pine forests, meadows and colourful lakes in a high valley above
                                Gilgit.</p>
                            <a href="detail.php" class="view-link">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- HUNZA VALLEY -->
                <div class="col-12 col-md-6 col-lg-4 place-item" data-category="valleys">
                    <div class="place-card">
                        <img src="images/hunza-valley.jpg" alt="Hunza Valley">
                        <div class="card-content">
                            <div class="card-info">
                                <span>⌖ Hunza</span>
                                <span class="category-tag">VALLEY</span>
                            </div>
                            <h3>Hunza Valley</h3>
                            <p class="description">Terraced fields, apricot blossom in spring and mountain views all
                                around.</p>
                            <a href="hunza.php" class="view-link">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- BALTIT FORT -->
                <div class="col-12 col-md-6 col-lg-4 place-item" data-category="heritage">
                    <div class="place-card">
                        <img src="images/baltit-fort.jpg" alt="Baltit Fort">
                        <div class="card-content">
                            <div class="card-info">
                                <span>⌖ Hunza</span>
                                <span class="category-tag">HERITAGE</span>
                            </div>
                            <h3>Baltit Fort</h3>
                            <p class="description">A centuries-old fort above Karimabad, now a museum looking over
                                Hunza.</p>
                            <a href="detail.php" class="view-link">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- PASSU CONES -->
                <div class="col-12 col-md-6 col-lg-4 place-item" data-category="viewpoints">
                    <div class="place-card">
                        <img src="images/passu-cones.jpg" alt="Passu Cones">
                        <div class="card-content">
                            <div class="card-info">
                                <span>⌖ Upper Hunza</span>
                                <span class="category-tag">VIEWPOINT</span>
                            </div>
                            <h3>Passu Cones</h3>
                            <p class="description">The jagged Passu peaks rising above the Karakoram Highway in Gojal.
                            </p>
                            <a href="detail.php" class="view-link">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- GUPIS VALLEY -->
                <div class="col-12 col-md-6 col-lg-4 place-item" data-category="valleys">
                    <div class="place-card">
                        <img src="images/gupis-valley.jpg" alt="Gupis Valley">
                        <div class="card-content">
                            <div class="card-info">
                                <span>⌖ Ghizer</span>
                                <span class="category-tag">VALLEY</span>
                            </div>
                            <h3>Gupis Valley</h3>
                            <p class="description">Turquoise rivers and green fields on the road from Gilgit towards
                                Shandur.</p>
                            <a href="detail.php" class="view-link">View details →</a>
                        </div>
                    </div>
                </div>

                <!-- KHARPOCHO FORT -->
                <div class="col-12 col-md-6 col-lg-4 place-item" data-category="heritage">
                    <div class="place-card">
                        <img src="images/kharpocho-fort.jpg" alt="Kharpocho Fort">
                        <div class="card-content">
                            <div class="card-info">
                                <span>⌖ Skardu</span>
                                <span class="category-tag">HERITAGE</span>
                            </div>
                            <h3>Kharpocho Fort</h3>
                            <p class="description">A hilltop fort above Skardu with wide views over the Indus valley.
                            </p>
                            <a href="detail.php" class="view-link">View details →</a>
                        </div>
                    </div>
                </div>

            </div>
    </section>

<?php require_once("./includes/footer.php"); ?>