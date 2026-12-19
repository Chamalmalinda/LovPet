<?php
session_start();

// Admin access only
if (!isset($_SESSION['user_type']) || $_SESSION['user_type'] !== 'admin') {
    header("Location: admin/");
    exit();
}

$success = $error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = $_POST['name'];
    $brand = $_POST['brand'];
    $quantity = $_POST['quantity'];
    $price = $_POST['price'];
    $description = $_POST['description'];

    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $imageData = file_get_contents($_FILES['image']['tmp_name']);

        $conn = new mysqli("localhost", "root", "", "lovpet_db");
        if ($conn->connect_error) {
            die("Connection failed: " . $conn->connect_error);
        }

        $stmt = $conn->prepare("INSERT INTO products (name, brand, quantity, price, description, image) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdsb", $name, $brand, $quantity, $price, $description, $null);
        $null = NULL;
        $stmt->send_long_data(5, $imageData);

        if ($stmt->execute()) {
            $success = "Product added successfully!";
        } else {
            $error = "Failed to add product.";
        }

        $stmt->close();
        $conn->close();
    } else {
        $error = "Please upload a valid image.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Add Product - LovPet 🐾</title>

    <!-- Google Fonts & Lucide Icons -->
    
    <script src="lucide.js"></script>

    <!-- Page Styles -->
    <link rel="stylesheet" href="admin-add-product.css">
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

    <!-- ===== ADMIN NAVIGATION ===== -->
    <nav class="admin-nav">
        <div class="container nav-content">
            <a href="admin-dashboard.php" class="logo">
                <div class="logo-icon">
                    <i data-lucide="paw-print"></i>
                </div>
                <span class="logo-text">LovPet Admin</span>
            </a>
            <a href="admin-dashboard.php#products" class="back-link">
                <i data-lucide="arrow-left"></i>
                <span>Back to Dashboard</span>
            </a>
        </div>
    </nav>

    <!-- ===== HERO SECTION ===== -->
    <section class="page-hero">
        <div class="hero-decoration hero-decoration-1"></div>
        <div class="hero-decoration hero-decoration-2"></div>
        <div class="container page-hero-content">
            <div class="section-badge">
                <i data-lucide="package-plus"></i>
                <span>Admin: Add Product</span>
            </div>
            <h1>Add New Product</h1>
            <p>List a new pet product on LovPet marketplace</p>
        </div>
    </section>

    <!-- ===== ADD PRODUCT FORM SECTION ===== -->
    <section class="form-section">
        <div class="container">
            <div class="product-form-container">
                
                <!-- Success / Error Messages -->
                <?php if ($success): ?>
                    <div class="alert alert-success">
                        <i data-lucide="check-circle"></i>
                        <span><?= htmlspecialchars($success) ?></span>
                    </div>
                <?php elseif ($error): ?>
                    <div class="alert alert-error">
                        <i data-lucide="alert-circle"></i>
                        <span><?= htmlspecialchars($error) ?></span>
                    </div>
                <?php endif; ?>

                <form class="product-form" method="POST" enctype="multipart/form-data">

                    <!-- Image Upload with Preview -->
                    <div class="form-group full-width">
                        <span class="form-label">
                            <i data-lucide="image"></i>
                            Product Image
                        </span>
                        <div class="upload-box" id="upload-box">
                            <i data-lucide="cloud-upload" style="width: 40px; height: 40px; color: var(--primary); margin-bottom: 12px;"></i>
                            <p id="upload-text">Drag & drop image here or click to browse</p>
                            <input type="file" id="imageUpload" name="image" accept="image/*" hidden required>
                            <div id="preview" class="preview-container"></div>
                        </div>
                    </div>

                    <!-- Product Details Grid -->
                    <div class="form-grid">
                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="tag"></i>
                                Product Name
                            </span>
                            <input type="text" name="name" placeholder="e.g., Premium Dog Food" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="building"></i>
                                Brand
                            </span>
                            <input type="text" name="brand" placeholder="e.g., Pedigree, Whiskas" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="package"></i>
                                Quantity
                            </span>
                            <input type="text" name="quantity" placeholder="e.g., 2kg, 1L, 10pcs" required>
                        </div>

                        <div class="form-group">
                            <span class="form-label">
                                <i data-lucide="coins"></i>
                                Price (LKR)
                            </span>
                            <input type="number" step="0.01" name="price" placeholder="e.g., 2500.00" min="0" required>
                        </div>

                        <div class="form-group full-width">
                            <span class="form-label">
                                <i data-lucide="file-text"></i>
                                Description
                            </span>
                            <textarea name="description" rows="5" placeholder="Product details, features, benefits..." required></textarea>
                        </div>
                    </div>

                    <!-- Form Actions -->
                    <div class="form-actions">
                        <button type="submit" class="submit-btn">
                            <i data-lucide="check-circle"></i>
                            <span>Add Product</span>
                        </button>
                        <a href="admin-dashboard.php#products" class="cancel-btn">
                            <i data-lucide="x-circle"></i>
                            <span>Cancel</span>
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </section>

    <!-- Image Preview & Lucide Icons Script -->
    <script>
        lucide.createIcons();

        // ----- Image Upload & Preview -----
        const uploadBox = document.getElementById('upload-box');
        const imageInput = document.getElementById('imageUpload');
        const preview = document.getElementById('preview');
        const uploadText = document.getElementById('upload-text');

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
            if (e.dataTransfer.files && e.dataTransfer.files[0]) {
                imageInput.files = e.dataTransfer.files;
                previewImage(e.dataTransfer.files[0]);
            }
        });

        imageInput.addEventListener('change', () => {
            if (imageInput.files && imageInput.files[0]) {
                previewImage(imageInput.files[0]);
            }
        });

        function previewImage(file) {
            const reader = new FileReader();
            reader.onload = function(e) {
                preview.innerHTML = '';
                preview.style.display = 'block';
                const img = document.createElement('img');
                img.src = e.target.result;
                img.alt = 'Product Preview';
                preview.appendChild(img);
                uploadText.style.display = 'none';
            };
            reader.readAsDataURL(file);
        }
    </script>

</body>
</html>