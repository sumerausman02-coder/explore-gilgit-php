<?php 
$title = "detail - Explore Gilgit | Discover the North";
require_once("./includes/header.php"); 
?>

<body>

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

      <!-- Detail Page -->
    <main class="container detail-page">

        <p class="breadcrumb-text">
            Home / Places / <strong>Naltar Valley</strong>
        </p>

        <div class="detail-heading">
            <div>
                <span class="detail-tag">VALLEY</span>
                <span class="detail-tag">GILGIT</span>
                <h1>Naltar Valley</h1>
            </div>

            <div class="detail-buttons">
                <a href="plan.php" class="btn btn-dark">Plan this trip</a>
                <a href="contact.php" class="btn btn-outline-dark">Ask about Naltar</a>
            </div>
        </div>

        <img src="images/naltar-valley.jpg"
             class="detail-main-image"
             alt="Naltar Valley">


<!-- About Naltar Section -->

<!-- About and Information Layout -->
<section class="detail-info-section">

    <div class="detail-main-content">

        <div class="detail-about">
            <h2>About Naltar</h2>

            <p>
                Naltar is a high valley above Gilgit, known for its pine forests,
                wide meadows and small lakes in shades of green and blue.
                In summer it is a cool escape for walks and picnics.
            </p>

            <p>
                In winter the valley turns white, and its ski slopes make it
                one of the few places in Pakistan to ski.
            </p>
        </div>

        <section class="things-to-do">
            <h2>Things to do</h2>

            <div class="activity-grid">

                <div class="activity-card">
                    <div class="activity-icon"><i class="bi bi-mountain"></i></div>
                    <div>
                        <h3>Walk the meadows</h3>
                        <p>Easy trails through forest and grassland.</p>
                    </div>
                </div>

                <div class="activity-card">
                    <div class="activity-icon"><i class="bi bi-water"></i></div>
                    <div>
                        <h3>Visit the lakes</h3>
                        <p>Clear, colourful water surrounded by trees.</p>
                    </div>
                </div>

                <div class="activity-card">
                    <div class="activity-icon"><i class="bi bi-snow"></i></div>
                    <div>
                        <h3>Ski in winter</h3>
                        <p>Snowy slopes when the valley turns white.</p>
                    </div>
                </div>

                <div class="activity-card">
                    <div class="activity-icon"><i class="bi bi-camera"></i></div>
                    <div>
                        <h3>Photography</h3>
                        <p>Forests, reflections and mountain light.</p>
                    </div>
                </div>

            </div>
        </section>

    </div>

    <aside class="good-to-know">
        <h3>Good to know</h3>

        <div>
            <span>REGION</span>
            <p>Gilgit district</p>
        </div>

        <div>
            <span>GETTING THERE</span>
            <p>By jeep from Gilgit</p>
        </div>

        <div>
            <span>BEST FOR</span>
            <p>Lakes, walks, skiing</p>
        </div>

        <div>
            <span>WHEN TO GO</span>
            <p>Summer for lakes, winter for snow</p>
        </div>

        <a href="plan.php" class="btn estimate-btn">Estimate the cost</a>
    </aside>

</section>




<!-- Recommended Places -->
<section class="recommended-places">

    <h2>You might also like</h2>

    <div class="recommended-grid">

        <a href="hunza.php" class="recommended-card">
            <img src="images/hunza-valley.jpg" alt="Hunza Valley">
            <div class="recommended-content">
                <span>Hunza · Valley</span>
                <h3>Hunza Valley</h3>
            </div>
        </a>

        <a href="detail.php" class="recommended-card">
            <img src="images/baltit-fort.jpg" alt="Baltit Fort">
            <div class="recommended-content">
                <span>Hunza · Heritage</span>
                <h3>Baltit Fort</h3>
            </div>
        </a>

        <a href="detail.php" class="recommended-card">
            <img src="images/gupis-valley.jpg" alt="Gupis Valley">
            <div class="recommended-content">
                <span>Ghizer · Valley</span>
                <h3>Gupis Valley</h3>
            </div>
        </a>

    </div>

</section>



    </main>



    <?php require_once("./includes/footer.php"); ?>
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let days = 3;
        let people = 2;
        let stayRate = 4000;

        function updateTotal() {
            const total = days * people * stayRate;

            document.getElementById("daysValue").textContent = days;
            document.getElementById("peopleValue").textContent = people;

            document.getElementById("totalCost").textContent =
                "PKR " + total.toLocaleString("en-PK");
        }

        function changeDays(amount) {
            days = Math.max(1, days + amount);
            updateTotal();
        }

        function changePeople(amount) {
            people = Math.max(1, people + amount);
            updateTotal();
        }

        function selectStay(type, button) {
            const rates = {
                budget: 2500,
                standard: 4000,
                comfort: 7000
            };

            stayRate = rates[type];

            document.querySelectorAll(".stay-options button")
                .forEach(btn => btn.classList.remove("active"));

            button.classList.add("active");

            updateTotal();
        }

        updateTotal();
    </script>

</body>

</html>