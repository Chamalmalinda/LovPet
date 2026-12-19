<?php
session_start();
// Check login status for JavaScript
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Find a Pet - LovPet</title>
    <link rel="stylesheet" href="find-pet.css" />
    
    
    
    <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>

<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

    <!-- Navigation (same as before) -->
    <?php require __DIR__.'/navigation.php'; ?>

    <!-- Hero Section (unchanged) -->
    <section class="page-hero">
        <div class="hero-decoration hero-decoration-1"></div>
        <div class="hero-decoration hero-decoration-2"></div>
        <div class="container">
            <div class="page-hero-content">
                <span class="section-badge">
                    <i data-lucide="heart"></i>
                    <span>Find Your Perfect Match</span>
                </span>
                <h1>Browse Available Pets</h1>
                <p>Discover loving companions from verified sellers across Sri Lanka</p>
            </div>
        </div>
    </section>

    <!-- Filter and Search Section (unchanged) -->
    <section class="filter-section-wrapper">
        <div class="container">
            <div class="filter-search-container">
                <div class="search-box">
                    <i data-lucide="search"></i>
                    <input type="text" id="searchInput" placeholder="Search by name or breed..." />
                </div>
                <div class="category-filter">
                    <div class="filter-label">
                        <i data-lucide="filter"></i>
                        <span>Category</span>
                    </div>
                    <select id="categoryFilter">
                        <option value="all">All Pets</option>
                        <option value="dog">Dogs</option>
                        <option value="cat">Cats</option>
                        <option value="bird">Birds</option>
                        <option value="fish">Fish</option>
                        <option value="others">Others</option>
                    </select>
                </div>
                <div class="results-count">
                    <i data-lucide="list"></i>
                    <span id="resultsCount">0 pets found</span>
                </div>
            </div>
        </div>
    </section>

    <!-- Pets Grid Section -->
    <section class="pets-section">
        <div class="container">
            <div class="pet-grid" id="petGrid">
                <?php
                $conn = new mysqli("localhost", "root", "", "lovpet_db");
                if ($conn->connect_error) {
                    die("Connection failed: " . $conn->connect_error);
                }

                $sql = "SELECT * FROM pets ORDER BY id DESC";
                $result = $conn->query($sql);

                if ($result && $result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        $petId = $row['id'];
                        $name = htmlspecialchars($row['name']);
                        $breed = htmlspecialchars($row['breed']);
                        $gender = htmlspecialchars($row['gender']);
                        $age = htmlspecialchars($row['age']) . ' months';
                        $location = htmlspecialchars($row['address']);
                        $price = $row['price'];
                        $description = htmlspecialchars($row['description']);
                        $image = htmlspecialchars($row['image']);

                        echo '
                        <div class="pet-card" 
                            data-pet-id="' . $petId . '"
                            data-name="' . $name . '"
                            data-breed="' . $breed . '"
                            data-gender="' . $gender . '"
                            data-age="' . $age . '"
                            data-location="' . $location . '"
                            data-price="' . $price . '"
                            data-description="' . $description . '"
                            data-image="' . $image . '"
                            data-category="' . strtolower($breed) . '">

                            <div class="pet-card-image">
                                <img src="' . $image . '" alt="' . $name . '">
                                <div class="pet-badge">
                                    <i data-lucide="heart"></i>
                                </div>
                            </div>

                            <div class="pet-card-content">
                                <h3>' . $name . '</h3>
                                <div class="pet-info">
                                    <div class="info-item">
                                        <i data-lucide="info"></i>
                                        <span>' . $breed . '</span>
                                    </div>
                                    <div class="info-item">
                                        <i data-lucide="map-pin"></i>
                                        <span>' . $location . '</span>
                                    </div>
                                </div>

                                <div class="pet-price">
                                    <span class="price-label">Price</span>
                                    <span class="price-value">LKR ' . number_format($price) . '</span>
                                </div>

                                <!-- Action Buttons -->
                                <div class="pet-actions">
                                    <button class="buy-now-btn" onclick="handleBuyNow(this)">
                                        <i data-lucide="zap"></i>
                                        <span>Buy Now</span>
                                    </button>
                                    <button class="add-to-cart-btn" onclick="handleAddToCart(this)">
                                        <i data-lucide="shopping-cart"></i>
                                        <span>Add to Cart</span>
                                    </button>
                                    <a href="petoverview.php?id=' . $petId . '" class="view-details-btn">
                                        <i data-lucide="eye"></i>
                                        <span>Details</span>
                                    </a>
                                </div>
                            </div>
                        </div>
                        ';
                    }
                } else {
                    echo '
                    <div class="no-results">
                        <i data-lucide="search-x"></i>
                        <h3>No Pets Found</h3>
                        <p>Check back later for new additions to our pet family!</p>
                    </div>
                    ';
                }

                $conn->close();
                ?>
            </div>
        </div>
    </section>

    <!-- Toast Container (unchanged) -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Footer (unchanged) -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">

                <div class="footer-column footer-brand">
                    <div class="footer-logo">
                        <div class="logo-icon">
                            <i data-lucide="paw-print"></i>
                        </div>
                        <span class="logo-text">LovPet</span>
                    </div>
                    <p class="footer-description">Connecting loving pets with caring families across Sri Lanka since 2020.</p>
                    <div class="social-links">
                        <a href="https://www.instagram.com/" target="_blank" aria-label="Instagram">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"/><line x1="17.5" x2="17.51" y1="6.5" y2="6.5"/></svg>
                        </a>
                        <a href="https://www.facebook.com/" target="_blank" aria-label="Facebook">
                            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"/></svg>
                        </a>
                    </div>
                </div>

                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="find-pet.php">Find a Pet</a></li>
                        <li><a href="product.php">Products</a></li>
                        <li><a href="display-notice.php">Lost Pet Notice</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="faq.php">FAQs</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="cart.php">Cart</a></li>
                        <li><a href="register.php">Sign Up</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <ul class="contact-list">
                        <li>
                            <i data-lucide="mail"></i>
                            <span>lovpet123@gmail.com</span>
                        </li>
                        <li>
                            <i data-lucide="phone"></i>
                            <span>071-4577814</span>
                        </li>
                    </ul>
                </div>

            </div>

            <div class="footer-bottom">
                <p>&copy; 2025 LovPet Care. All rights reserved | Company registration PQ 113 | Powered by eDesigners</p>
            </div>
        </div>
    </footer>

    <script>
        // Pass login status to JavaScript
        const isLoggedIn = <?= $isLoggedIn ?>;

        // Initialize Lucide icons
        lucide.createIcons();

        // ========== CART FUNCTIONS ==========
        function addToCart(petData, buyNow = false) {
            if (!isLoggedIn) {
                showToast('Please login to continue', 'error');
                setTimeout(() => { window.location.href = 'login.php'; }, 2000);
                return;
            }

            const formData = new FormData();
            formData.append('name', petData.name);
            formData.append('breed', petData.breed);
            formData.append('gender', petData.gender);
            formData.append('age', petData.age);
            formData.append('address', petData.location);
            formData.append('price', petData.price);
            formData.append('description', petData.description);
            formData.append('image', petData.image);

            fetch('add_to_cart.php', {
                    headers: {Accept:'application/json'},
                    method: 'POST',
                    body: formData
                })
                .then(response => {
                    if (!response.ok) throw new Error('Cart update failed');
                    return response.json();
                })
                .then(data => {
                    document.querySelector('.lp-cart').lastChild.textContent = 'Cart (' + data.count + ')';
                    if (buyNow) {
                        window.location.href = 'checkout.php';
                    } else {
                        showToast('Pet added to cart!', 'success');
                    }
                })
                .catch(error => {
                    showToast('Something went wrong. Please try again.', 'error');
                    console.error('Error:', error);
                });
        }

        function handleBuyNow(button) {
            const petCard = button.closest('.pet-card');
            const petData = {
                name: petCard.dataset.name,
                breed: petCard.dataset.breed,
                gender: petCard.dataset.gender,
                age: petCard.dataset.age,
                location: petCard.dataset.location,
                price: petCard.dataset.price,
                description: petCard.dataset.description,
                image: petCard.dataset.image
            };
            addToCart(petData, true);
        }

        function handleAddToCart(button) {
            const petCard = button.closest('.pet-card');
            const petData = {
                name: petCard.dataset.name,
                breed: petCard.dataset.breed,
                gender: petCard.dataset.gender,
                age: petCard.dataset.age,
                location: petCard.dataset.location,
                price: petCard.dataset.price,
                description: petCard.dataset.description,
                image: petCard.dataset.image
            };
            addToCart(petData, false);
        }

        // ========== TOAST NOTIFICATIONS ==========


        // ========== FILTERING (unchanged) ==========
        let currentSearch = '';
        let currentCategory = 'all';

        function filterPets() {
            const query = currentSearch.toLowerCase();
            let visibleCount = 0;
            const totalPets = document.querySelectorAll('.pet-card').length;

            const categoryKeywords = {
                dog: ["dog", "labrador", "bulldog", "german shepherd", "beagle", "poodle", "husky", "retriever"],
                cat: ["cat", "persian", "siamese", "maine coon", "bengal", "ragdoll"],
                bird: ["bird", "parrot", "macaw", "cockatoo", "parakeet", "canary"],
                fish: ["fish", "goldfish", "betta", "guppy", "koi", "tetra"]
            };

            document.querySelectorAll('.pet-card').forEach(card => {
                const name = card.dataset.name.toLowerCase();
                const breed = card.dataset.breed.toLowerCase();

                const matchesSearch = name.includes(query) || breed.includes(query);

                let matchesCategory = true;
                if (currentCategory !== 'all') {
                    if (currentCategory === 'others') {
                        const allKnown = [].concat(...Object.values(categoryKeywords));
                        const isKnown = allKnown.some(kw => breed.includes(kw));
                        matchesCategory = !isKnown;
                    } else {
                        const keywords = categoryKeywords[currentCategory] || [];
                        matchesCategory = keywords.some(kw => breed.includes(kw));
                    }
                }

                if (matchesSearch && matchesCategory) {
                    card.style.display = 'block';
                    visibleCount++;
                } else {
                    card.style.display = 'none';
                }
            });

            document.getElementById('resultsCount').textContent = `${visibleCount} pets found`;

            const existingMessage = document.getElementById('filteredNoResults');
            if (visibleCount === 0 && totalPets > 0) {
                if (!existingMessage) {
                    const noResultsDiv = document.createElement('div');
                    noResultsDiv.id = 'filteredNoResults';
                    noResultsDiv.className = 'no-results';
                    noResultsDiv.innerHTML = `
                        <i data-lucide="search-x"></i>
                        <h3>No Pets Match Your Search or Filters</h3>
                        <p>Try different keywords or change the category.</p>
                    `;
                    document.getElementById('petGrid').appendChild(noResultsDiv);
                    lucide.createIcons();
                }
            } else {
                if (existingMessage) existingMessage.remove();
            }
        }

        document.getElementById('searchInput').addEventListener('input', function() {
            currentSearch = this.value.trim();
            filterPets();
        });

        document.getElementById('categoryFilter').addEventListener('change', function() {
            currentCategory = this.value.toLowerCase();
            filterPets();
        });

        filterPets();
        setTimeout(() => lucide.createIcons(), 500);
    </script>


</body>

</html>