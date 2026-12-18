<?php 
$title = "Plan - Explore Gilgit | Discover the North";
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

    <!-- Page Hero Section -->
    <section class="plan-hero">
        <div class="container">
            <p class="section-label">PLAN A TRIP</p>

            <h1>Plan your journey north</h1>

            <p class="plan-intro">
                Estimate your budget, borrow our sample route, and pack well
                before you go.
            </p>
        </div>
    </section>


    <!-- Trip Calculator and Sample Route -->
    <section class="plan-content">
        <div class="container">
            <div class="row g-4">

                <!-- Trip Cost Calculator -->

                <!-- Trip Cost Calculator -->
                <div class="col-lg-5">
                    <div class="calculator-card">

                        <h2>Trip cost calculator</h2>

                        <!-- Days -->
                        <div class="calculator-row">
                            <label>Days</label>
                            <div class="counter">
                                <button type="button" onclick="changeDays(-1)">−</button>
                                <span id="daysValue">3</span>
                                <button type="button" onclick="changeDays(1)">+</button>
                            </div>
                        </div>

                        <!-- People -->
                        <div class="calculator-row">
                            <label>People</label>
                            <div class="counter">
                                <button type="button" onclick="changePeople(-1)">−</button>
                                <span id="peopleValue">2</span>
                                <button type="button" onclick="changePeople(1)">+</button>
                            </div>
                        </div>

                        <!-- Stay -->
                        <div class="stay-heading">Stay</div>

                        <div class="stay-options">
                            <button type="button" onclick="selectStay('budget', this)">Budget</button>
                            <button type="button" class="active"
                                onclick="selectStay('standard', this)">Standard</button>
                            <button type="button" onclick="selectStay('comfort', this)">Comfort</button>
                        </div>

                        <!-- Estimated Total -->
                        <div class="estimated-total">
                            <span>Estimated total</span>
                            <strong id="totalCost">PKR 24,000</strong>
                        </div>

                        <p class="rate-note">
                            Example rates per person per day:<br>
                            Budget 2,500 · Standard 4,000 · Comfort 7,000 PKR
                        </p>

                    </div>
                </div>


                <!-- Sample Route -->
                <div class="col-lg-7">
                    <div class="route-heading">
                        <h2>A sample 3-day route</h2>
                        <p>A simple first trip, starting and ending in Gilgit.</p>
                    </div>

                    <a href="detail.php" class="route-card">
                        <img src="images/naltar-valley.jpg" alt="Naltar Valley">
                        <div>
                            <span>DAY 1</span>
                            <h3>Naltar Valley</h3>
                            <p>A day trip by jeep from Gilgit to the meadows and lakes.</p>
                        </div>
                    </a>

                    <a href="hunza.php" class="route-card">
                        <img src="images/hunza-valley.jpg" alt="Hunza Valley">
                        <div>
                            <span>DAY 2</span>
                            <h3>Hunza Valley</h3>
                            <p>Drive up the Karakoram Highway and stay in Karimabad.</p>
                        </div>
                    </a>

                    <a href="places.php" class="route-card">
                        <img src="images/baltit-fort.jpg" alt="Baltit Fort">
                        <div>
                            <span>DAY 3</span>
                            <h3>Baltit Fort</h3>
                            <p>Visit the fort in the morning, then return to Gilgit.</p>
                        </div>
                    </a>
                </div>

            </div>
        </div>
    </section>


    <!-- Before You Go -->
    <section class="before-you-go">
        <div class="container">

            <h2>Before you go</h2>

            <div class="row g-3">

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="tip-card">
                        <i class="bi bi-backpack"></i>
                        <h3>Pack warm layers</h3>
                        <p>Mountain temperatures can drop quickly, even during summer. Carry warm clothes for chilly
                            evenings.</p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="tip-card">
                        <i class="bi bi-cash"></i>
                        <h3>Carry some cash</h3>
                        <p>Keep enough cash for small shops, local transport and remote areas where ATMs may not be
                            available.</p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="tip-card">
                        <i class="bi bi-clock"></i>
                        <h3>Allow extra time</h3>
                        <p>Mountain roads and changing weather can cause delays. Keep some flexibility in your travel
                            schedule.</p>
                    </div>
                </div>

                <div class="col-12 col-sm-6 col-lg-3">
                    <div class="tip-card">
                        <i class="bi bi-heart"></i>
                        <h3>Respect local ways</h3>
                        <p>Respect local customs, dress modestly and ask permission before taking photographs of people.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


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