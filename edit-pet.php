<?php
session_start();

// Seller access only
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'seller') {
    header("Location: login.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lovpet_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$userId = $_SESSION['user_id'];

// Check if pet ID is provided
if (!isset($_GET['id'])) {
    echo "Pet ID not provided.";
    exit();
}

$petId = intval($_GET['id']);
$petQuery = $conn->query("SELECT * FROM pets WHERE id = $petId AND seller_id = $userId");

if ($petQuery->num_rows === 0) {
    echo "Pet not found or access denied.";
    exit();
}

$pet = $petQuery->fetch_assoc();

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $conn->real_escape_string($_POST['petName']);
    $category = $conn->real_escape_string($_POST['category']);
    $breed = $conn->real_escape_string($_POST['breed']);
    $gender = $conn->real_escape_string($_POST['gender']);
    $age = intval($_POST['age']);
    $color = $conn->real_escape_string($_POST['color']);
    $address = $conn->real_escape_string($_POST['address']);
    $contact = $conn->real_escape_string($_POST['number']);
    $vaccinated = $conn->real_escape_string($_POST['vaccinated']);
    $price = floatval($_POST['price']);
    $desc = $conn->real_escape_string($_POST['description']);

    // Handle multiple image uploads
    $uploaded_images = [];
    $target_dir = "uploads/";

    // Check if new images were uploaded
    if (!empty($_FILES['images']['name'][0])) {
        // Create upload directory if not exists
        if (!file_exists($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

        foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
            if ($_FILES['images']['error'][$key] === UPLOAD_ERR_OK) {
                $file_name = $_FILES['images']['name'][$key];
                $file_ext = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));

                // Validate file type
                if (!in_array($file_ext, $allowed_types)) {
                    $_SESSION['flash']='Could not save your changes. Check the image and try again.'; header("Location: edit-pet.php?id=$petId"); exit;
                    exit();
                }

                // Validate image
                $check = getimagesize($tmp_name);
                if ($check === false) {
                    $_SESSION['flash']='Could not save your changes. Check the image and try again.'; header("Location: edit-pet.php?id=$petId"); exit;
                    exit();
                }

                // Generate unique filename
                $new_file_name = time() . '_' . uniqid() . '.' . $file_ext;
                $target_file = $target_dir . $new_file_name;

                if (move_uploaded_file($tmp_name, $target_file)) {
                    $uploaded_images[] = $target_file;
                } else {
                    $_SESSION['flash']='Could not save your changes. Check the image and try again.'; header("Location: edit-pet.php?id=$petId"); exit;
                    exit();
                }
            }
        }

        // If new images uploaded, set paths
        if (!empty($uploaded_images)) {
            $main_image = $uploaded_images[0];
            $all_images = implode(',', $uploaded_images);
        } else {
            // No new images, keep existing
            $main_image = $pet['image'];
            $all_images = $pet['images'];
        }
    } else {
        // No new images uploaded, keep existing
        $main_image = $pet['image'];
        $all_images = $pet['images'];
    }

    // Update query
    $updateSql = "UPDATE pets SET
                    name='$name', category='$category', breed='$breed',
                    gender='$gender', age=$age, color='$color',
                    address='$address', contact='$contact',
                    vaccinated='$vaccinated', price=$price,
                    description='$desc', image='$main_image', images='$all_images'
                  WHERE id=$petId AND seller_id=$userId";

    if ($conn->query($updateSql) === TRUE) {
        $_SESSION['flash']='Pet updated successfully.'; header('Location: seller_dashboard.php');
        exit();
    } else {
        $_SESSION['flash']='Could not save your changes. Check the image and try again.'; header("Location: edit-pet.php?id=$petId"); exit;
    }
}

$conn->close();

// Prepare existing images array for preview
$existing_images = [];
if (!empty($pet['images'])) {
    $existing_images = explode(',', $pet['images']);
} elseif (!empty($pet['image'])) {
    $existing_images = [$pet['image']];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Pet - LovPet Seller 🐾</title>
    
    <!-- Google Fonts & Lucide Icons -->
    
    <script src="lucide.js"></script>
    
    <!-- Page Styles -->
    <link rel="stylesheet" href="edit-pet.css">
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

    <!-- ===== NAVIGATION ===== -->
    <?php require __DIR__.'/navigation.php'; ?>

    <!-- ===== HERO SECTION ===== -->
    <section class="page-hero">
        <div class="hero-decoration hero-decoration-1"></div>
        <div class="hero-decoration hero-decoration-2"></div>
        <div class="container page-hero-content">
            <div class="section-badge">
                <i data-lucide="edit"></i>
                <span>Edit Listing</span>
            </div>
            <h1>Edit Pet Details</h1>
            <p>Update your pet's information and keep their profile accurate</p>
        </div>
    </section>

    <!-- ===== EDIT PET FORM SECTION ===== -->
    <section class="form-section">
        <div class="container">
            <div class="pet-form-container">
                <form class="pet-form" method="POST" enctype="multipart/form-data">
                    
                    <!-- Multiple Image Upload with Preview -->
                    <div class="form-group full-width">
                        <span class="form-label">
                            <i data-lucide="image"></i>
                            Pet Photographs (You can select multiple)
                        </span>
                        <div class="upload-box" id="upload-box">
                            <i data-lucide="cloud-upload" style="width: 40px; height: 40px; color: var(--primary-color); margin-bottom: 12px;"></i>
                            <p id="upload-text">Drag & drop images here or click to browse (multiple allowed)</p>
                            <input type="file" id="imageUpload" name="images[]" accept="image/*" multiple>
                            <div id="preview" class="preview-container preview-grid">
                                <?php foreach ($existing_images as $img): ?>
                                    <div class="preview-item">
                                        <img src="<?= htmlspecialchars($img) ?>" alt="Pet Image">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                        <p class="help-text">Leave empty to keep current images. If you upload new images, they will replace all existing images.</p>
                    </div>

                    <!-- Pet Details Grid -->
                    <div class="form-grid">
                        <!-- Left Column -->
                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="tag"></i>
                                Pet Name
                            </span>
                            <input type="text" id="petName" name="petName" value="<?= htmlspecialchars($pet['name']) ?>" placeholder="e.g., Max, Bella" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="list"></i>
                                Category
                            </span>
                            <select id="category" name="category" required>
                                <option value="Dog" <?= $pet['category'] == 'Dog' ? 'selected' : '' ?>>🐕 Dog</option>
                                <option value="Cat" <?= $pet['category'] == 'Cat' ? 'selected' : '' ?>>🐈 Cat</option>
                                <option value="Bird" <?= $pet['category'] == 'Bird' ? 'selected' : '' ?>>🦜 Bird</option>
                                <option value="Fish" <?= $pet['category'] == 'Fish' ? 'selected' : '' ?>>🐠 Fish</option>
                                <option value="Rabbit" <?= $pet['category'] == 'Rabbit' ? 'selected' : '' ?>>🐇 Rabbit</option>
                                <option value="Others" <?= $pet['category'] == 'Others' ? 'selected' : '' ?>>🐾 Others</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="paw-print"></i>
                                Breed
                            </span>
                            <input type="text" id="breed" name="breed" value="<?= htmlspecialchars($pet['breed']) ?>" placeholder="e.g., Labrador, Persian" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="venus-and-mars"></i>
                                Gender
                            </span>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Male" <?= $pet['gender'] == 'Male' ? 'checked' : '' ?> required>
                                    <span>Male</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="gender" value="Female" <?= $pet['gender'] == 'Female' ? 'checked' : '' ?>>
                                    <span>Female</span>
                                </label>
                            </div>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="clock"></i>
                                Age (months)
                            </span>
                            <input type="number" id="age" name="age" value="<?= $pet['age'] ?>" placeholder="e.g., 12" min="0" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="droplet"></i>
                                Color
                            </span>
                            <input type="text" id="color" name="color" value="<?= htmlspecialchars($pet['color']) ?>" placeholder="e.g., Golden, Black" required>
                        </div>

                        <!-- Vaccinated Field (NEW) -->
                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="syringe"></i>
                                Vaccinated
                            </span>
                            <div class="radio-group">
                                <label class="radio-label">
                                    <input type="radio" name="vaccinated" value="Yes" <?= ($pet['vaccinated'] ?? 'Yes') == 'Yes' ? 'checked' : '' ?> required>
                                    <span>Yes</span>
                                </label>
                                <label class="radio-label">
                                    <input type="radio" name="vaccinated" value="No" <?= ($pet['vaccinated'] ?? 'Yes') == 'No' ? 'checked' : '' ?>>
                                    <span>No</span>
                                </label>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="map-pin"></i>
                                Location / Address
                            </span>
                            <input type="text" id="address" name="address" value="<?= htmlspecialchars($pet['address']) ?>" placeholder="City, District" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="phone"></i>
                                Contact Number
                            </span>
                            <input type="tel" id="number" name="number" value="<?= htmlspecialchars($pet['contact']) ?>" placeholder="071 234 5678" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="coins"></i>
                                Price (LKR)
                            </span>
                            <input type="number" step="0.01" id="price" name="price" value="<?= $pet['price'] ?>" placeholder="e.g., 25000" min="0" required>
                        </div>

                        <div class="form-group full-width">
                            <span class="form-label">
                                <i data-lucide="file-text"></i>
                                Description
                            </span>
                            <textarea id="description" name="description" rows="5" placeholder="Tell us about this pet's personality, health, and story..." required><?= htmlspecialchars($pet['description']) ?></textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i data-lucide="check-circle"></i>
                            <span>Update Pet Details</span>
                        </button>
                        <button type="button" class="cancel-btn" onclick="window.location='seller_dashboard.php'">
                            <i data-lucide="x-circle"></i>
                            <span>Cancel</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER ===== -->
    <footer class="footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-brand">
                    <div class="footer-logo">
                        <div class="logo-icon">
                            <i data-lucide="paw-print"></i>
                        </div>
                        <span class="logo-text">LovPet</span>
                    </div>
                    <p class="footer-description">
                        Sri Lanka's most trusted pet platform. Find your perfect companion and give them the care they deserve.
                    </p>
                    <div class="social-links">
                        
                        
                        
                    </div>
                </div>

                <div class="footer-column">
                    <h4>Quick Links</h4>
                    <ul>
                        <li><a href="index.php">Home</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="find-pet.php">Find a Pet</a></li>
                        <li><a href="addpet.php">Add Pets</a></li>
                        <li><a href="product.php">Products</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Support</h4>
                    <ul>
                        <li><a href="faq.php">FAQs</a></li>
                        <li><a href="terms.php">Terms of Service</a></li>
                        <li><a href="privacy.php">Privacy Policy</a></li>
                        <li><a href="cart.php">Cart</a></li>
                    </ul>
                </div>

                <div class="footer-column">
                    <h4>Contact Us</h4>
                    <ul class="contact-list">
                        <li><i data-lucide="mail"></i><span>lovpet123@gmail.com</span></li>
                        <li><i data-lucide="phone"></i><span>071-4577814</span></li>
                        <li><i data-lucide="map-pin"></i><span>Colombo, Sri Lanka</span></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 LovPet Care. All rights reserved | Company registration PQ 113 | Powered by eDesigners</p>
            </div>
        </div>
    </footer>

    <!-- Image Preview & Mobile Menu Script -->
    <script>
        // Initialize Lucide icons
        lucide.createIcons();

        // ----- Multiple Image Upload & Preview -----
        const uploadBox = document.getElementById('upload-box');
        const imageInput = document.getElementById('imageUpload');
        const preview = document.getElementById('preview');
        const uploadText = document.getElementById('upload-text');

        // If there are already preview items, hide the default text
        if (preview.children.length > 0) {
            uploadText.style.display = 'none';
        }

        uploadBox.addEventListener('click', () => imageInput.click());

        uploadBox.addEventListener('dragover', (e) => {
            e.preventDefault();
            uploadBox.classList.add('dragover');
        });

        uploadBox.addEventListener('dragleave', () => {
            uploadBox.classList.remove('dragover');
        });

        uploadBox.addEventListener('drop', (e) => {
            e.preventDefault();
            uploadBox.classList.remove('dragover');
            if (e.dataTransfer.files && e.dataTransfer.files.length > 0) {
                imageInput.files = e.dataTransfer.files;
                previewImages(imageInput.files);
            }
        });

        imageInput.addEventListener('change', () => {
            if (imageInput.files && imageInput.files.length > 0) {
                previewImages(imageInput.files);
            }
        });

        function previewImages(files) {
            // Clear existing preview
            preview.innerHTML = '';
            preview.style.display = 'grid';
            uploadText.style.display = 'none';

            Array.from(files).forEach(file => {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const imgContainer = document.createElement('div');
                    imgContainer.className = 'preview-item';
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'New Pet Image';
                    
                    imgContainer.appendChild(img);
                    preview.appendChild(imgContainer);
                };
                reader.readAsDataURL(file);
            });
        }

        // ----- Mobile Menu Toggle -----
        const menuToggle = document.querySelector('.mobile-menu-toggle');
        const navMenu = document.querySelector('.nav-menu');

        if (menuToggle) {
            menuToggle.addEventListener('click', function() {
                navMenu.classList.toggle('active');
                this.classList.toggle('active');
            });
        }
    </script>

</body>
</html>