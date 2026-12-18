 <!-- Footer -->
    <footer class="site-footer">
        <div class="container">
            <div class="footer-content">

               <a class="navbar-brand footer-brand" href="index.php">
                    <img src="./images/logo-mountain.svg" alt="Explore Gilgit Logo">
                    <span>Explore Gilgit</span>
                </a>

                <div class="footer-links">
                    <a href="places.php">Places</a>
                    <a href="plan.php">Plan a trip</a>
                    <a href="contact.php">Contact</a>
                </div>

                <p class="footer-credit">
                    Photos: atp.com.pk · Built at Cologix, 2026
                </p>

            </div>
        </div>
    </footer>
    <!-- Bootstrap JavaScript -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

     <script>
        document.addEventListener("DOMContentLoaded", function () {

            const buttons = document.querySelectorAll(".filter-btn");
            const cards = document.querySelectorAll(".place-item");
            const count = document.querySelector(".places-count");

            buttons.forEach(function (button) {

                button.addEventListener("click", function () {

                    // Remove active class from all buttons
                    buttons.forEach(function (btn) {
                        btn.classList.remove("active");
                    });

                    // Activate clicked button
                    button.classList.add("active");

                    // Get selected category
                    const selected = button.textContent.trim().toLowerCase();

                    let visiblePlaces = 0;

                    // Filter destination cards
                    cards.forEach(function (card) {

                        const category = card.dataset.category;

                        if (selected === "all" || category === selected) {

                            card.style.display = "";

                            visiblePlaces++;

                        } else {

                            card.style.display = "none";

                        }

                    });

                    // Update place counter
                    count.textContent = visiblePlaces + " places";

                });

            });

        });
    </script>

</body>

</html>