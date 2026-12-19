<?php
session_start();
$isLoggedIn = isset($_SESSION['user_id']) ? 'true' : 'false';

// Get pet ID from URL
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: find-pet.php");
    exit();
}

$petId = intval($_GET['id']);

$conn = new mysqli("localhost", "root", "", "lovpet_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM pets WHERE id = $petId";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    $conn->close();
    header("Location: find-pet.php");
    exit();
}

$pet = $result->fetch_assoc();
$conn->close();

$name = htmlspecialchars($pet['name']);
$breed = htmlspecialchars($pet['breed']);
$gender = htmlspecialchars($pet['gender']);
$age = $pet['age'] . ' months';
$location = htmlspecialchars($pet['address']);
$price = $pet['price'];
$description = htmlspecialchars($pet['description']);
$color = htmlspecialchars($pet['color'] ?? '');
$vaccinated = htmlspecialchars($pet['vaccinated'] ?? 'Yes');
$contact = htmlspecialchars($pet['contact']);

// Handle multiple images
$images = array_values(array_unique(array_filter(array_map('trim',
    array_merge([$pet['image'] ?? ''], explode(',', $pet['images'] ?? ''))
))));
$mainImage = $images[0] ?? 'img/unavailable.svg';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $name ?> - Pet Overview | LovPet</title>
    <link rel="stylesheet" href="find-pet.css">
    <link rel="stylesheet" href="petoverview.css">
    
    <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

    <!-- Navigation (same as find-pet) -->
    <?php require __DIR__.'/navigation.php'; ?>

    <!-- Simple Hero -->
    <section class="page-hero">
        <div class="hero-decoration hero-decoration-1"></div>
        <div class="hero-decoration hero-decoration-2"></div>
        <div class="container">
            <div class="page-hero-content">
                <span class="section-badge">
                    <i data-lucide="info"></i>
                    <span>Pet Overview</span>
                </span>
                <h1><?= $name ?></h1>
                <p>Learn more about this lovely companion</p>
            </div>
        </div>
    </section>

    <!-- Main Content -->
    <section class="overview-section">
        <div class="container">
            <div class="overview-grid">

                <!-- Left Column: Image Gallery & Quick Info -->
                <div class="overview-left">
                    <div class="overview-gallery">
                        <div class="gallery-main">
                            <img id="mainGalleryImage" src="<?= htmlspecialchars($mainImage) ?>" alt="<?= $name ?>">
                        </div>
                        <?php if (count($images) > 1): ?>
                        <div class="gallery-thumbnails">
                            <?php foreach ($images as $index => $img): ?>
                            <div class="thumbnail <?= $index === 0 ? 'active' : '' ?>" onclick="changeMainImage(this.querySelector('img').src, this)">
                                <img src="<?= htmlspecialchars($img) ?>" alt="Thumbnail">
                            </div>
                            <?php endforeach; ?>
                        </div>
                        <?php endif; ?>
                    </div>

                    <div class="overview-quick-info">
                        <div class="quick-item">
                            <i data-lucide="info"></i>
                            <span><strong>Breed:</strong> <?= $breed ?></span>
                        </div>
                        <div class="quick-item">
                            <i data-lucide="user"></i>
                            <span><strong>Gender:</strong> <?= $gender ?></span>
                        </div>
                        <div class="quick-item">
                            <i data-lucide="calendar"></i>
                            <span><strong>Age:</strong> <?= $age ?></span>
                        </div>
                        <div class="quick-item">
                            <i data-lucide="droplet"></i>
                            <span><strong>Color:</strong> <?= $color ?></span>
                        </div>
                        <div class="quick-item">
                            <i data-lucide="map-pin"></i>
                            <span><strong>Location:</strong> <?= $location ?></span>
                        </div>
                        <div class="quick-item">
                            <i data-lucide="syringe"></i>
                            <span><strong>Vaccinated:</strong> <?= $vaccinated ?></span>
                        </div>
                        <div class="quick-item price">
                            <i data-lucide="coins"></i>
                            <span><strong>Price:</strong> LKR <?= number_format($price) ?></span>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Description & Actions -->
                <div class="overview-right">
                    <div class="overview-card">
                        <h2>About <?= $name ?></h2>
                        <p class="description"><?= nl2br($description) ?></p>

                        <div class="contact-info">
                            <h3><i data-lucide="phone"></i> Contact Seller</h3>
                            <p><strong>Phone:</strong> <a href="tel:<?= $contact ?>"><?= $contact ?></a></p>
                            <p class="note">Please mention LovPet when contacting.</p>
                        </div>

                        <div class="overview-actions">
                            <button class="buy-now-btn" onclick="handleBuyNow()">
                                <i data-lucide="zap"></i>
                                <span>Buy Now</span>
                            </button>
                            <button class="add-to-cart-btn" onclick="handleAddToCart()">
                                <i data-lucide="shopping-cart"></i>
                                <span>Add to Cart</span>
                            </button>
                        </div>

                        <a href="find-pet.php" class="back-link">
                            <i data-lucide="arrow-left"></i>
                            <span>Back to All Pets</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Toast Container -->
    <div id="toastContainer" class="toast-container"></div>

    <!-- Footer (same as find-pet) -->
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
                        <li><i data-lucide="mail"></i><span>lovpet123@gmail.com</span></li>
                        <li><i data-lucide="phone"></i><span>071-4577814</span></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 LovPet Care. All rights reserved | Company registration PQ 113 | Powered by eDesigners</p>
            </div>
        </div>
    </footer>

    <script>
        const isLoggedIn = <?= $isLoggedIn ?>;
        const petData = {
            name: '<?= addslashes($name) ?>',
            breed: '<?= addslashes($breed) ?>',
            gender: '<?= addslashes($gender) ?>',
            age: '<?= addslashes($age) ?>',
            location: '<?= addslashes($location) ?>',
            price: <?= $price ?>,
            description: '<?= addslashes($description) ?>',
            image: '<?= addslashes($mainImage) ?>'
        };

        lucide.createIcons();

        // Gallery thumbnail switching
        function changeMainImage(src, element) {
            document.getElementById('mainGalleryImage').src = src;
            document.querySelectorAll('.thumbnail').forEach(thumb => thumb.classList.remove('active'));
            element.classList.add('active');
        }

        // Toast function


        // Cart functions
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

        function handleBuyNow() {
            addToCart(petData, true);
        }

        function handleAddToCart() {
            addToCart(petData, false);
        }
    </script>
</body>
</html>