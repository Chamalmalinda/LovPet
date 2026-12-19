<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>LovPet - Pet Shop & Care</title>
  <link rel="stylesheet" href="style.css" />
  
  
  
  <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>

<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

  <!-- Top Bar -->
  <div class="top-bar">
    <div class="container top-bar-content">
      <div class="top-left">
        <a href="feedback.php" class="feedback-link">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"></path>
          </svg>
          <span>Feedback</span>
        </a>
      </div>
      <div class="top-right">
        <div class="contact-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
          </svg>
          <span>071-4577814</span>
        </div>
        <div class="contact-item">
          <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
            <path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"></path>
            <polyline points="22,6 12,13 2,6"></polyline>
          </svg>
          <span>lovpet123@gmail.com</span>
        </div>
      </div>
    </div>
  </div>

  <!-- Navigation -->

<?php
// Start session if not already (safe)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>

<?php require __DIR__.'/navigation.php'; ?>

  <section class="lp-feature">
    <div class="lp-intro">
      <span>LovPet &nbsp; / &nbsp; Sri Lanka</span>
      <h1>Find your new<br><em>best friend.</em></h1>
      <p>Meet dogs, cats and birds looking for a home. Explore listings and get in touch with sellers across Sri Lanka.</p>
      <div><a class="lp-action" href="find-pet.php">Browse pets <i data-lucide="arrow-right"></i></a><a href="product.php">Shop supplies</a></div>
    </div>
    <img src="img/Herodog.jpg" alt="A dog relaxing in the grass at sunset" fetchpriority="high">
  </section>
  <!-- Services Section -->
  <section class="services">
    <div class="container">
      <div class="section-header">
        <span class="section-badge">What We Offer</span>
        <h2>How can we help?</h2>

      </div>
      <div class="services-grid">
        
        <div class="service-card" data-tone="peach">
          <div class="service-icon">
            <i data-lucide="heart-handshake"></i>
          </div>
          <h3>Pet Adoption</h3>
          <p>Find adoption centres and learn how to welcome a pet into your home.</p>
          <a href="adoption.php" class="service-link">
            <span>Explore adoption</span>
            <i data-lucide="arrow-right"></i>
          </a>
        </div>

        <div class="service-card" data-tone="blue">
          <div class="featured-badge">
            <i data-lucide="star"></i>
            <span>Popular</span>
          </div>
          <div class="service-icon">
            <i data-lucide="shopping-bag"></i>
          </div>
          <h3>Pet Products</h3>
          <p>Browse food, toys and everyday supplies for your pet.</p>
          <a href="product.php" class="service-link">
            <span>Shop Now</span>
            <i data-lucide="arrow-right"></i>
          </a>
        </div>

        <div class="service-card" data-tone="gold">
          <div class="service-icon">
            <i data-lucide="map-pin"></i>
          </div>
          <h3>Lost Pet Notice</h3>
          <p>Report a missing pet or check recent notices in your area.</p>
          <a href="display-notice.php" class="service-link">
            <span>View Notices</span>
            <i data-lucide="arrow-right"></i>
          </a>
        </div>

      </div>
    </div>
  </section>

  <!-- Pet Care Section -->
  <section class="pet-care">
    <div class="container">
      <div class="section-header">
        <span class="section-badge">Expert Guides</span>
        <h2>Caring for your pet</h2>
        <p>Professional tips and advice for caring for your beloved companions</p>
      </div>
      <div class="care-grid">
        
        <div class="care-card">
          <div class="care-image care-image-dog">
            <div class="care-icon-wrapper">
              <i data-lucide="dog"></i>
            </div>
          </div>
          <div class="care-content">
            <h3>Dog Care</h3>
            <p>Essential tips for feeding, grooming, training, and keeping your dog healthy and happy.</p>
            <a href="dog-care.php" class="care-link">
              <span>Read Guide</span>
              <i data-lucide="arrow-right"></i>
            </a>
          </div>
        </div>

        <div class="care-card">
          <div class="care-image care-image-cat">
            <div class="care-icon-wrapper">
              <i data-lucide="cat"></i>
            </div>
          </div>
          <div class="care-content">
            <h3>Cat Care</h3>
            <p>Learn about proper nutrition, litter training, grooming, and health care for cats.</p>
            <a href="cat-care.php" class="care-link">
              <span>Read Guide</span>
              <i data-lucide="arrow-right"></i>
            </a>
          </div>
        </div>

        <div class="care-card">
          <div class="care-image care-image-bird">
            <div class="care-icon-wrapper">
              <i data-lucide="bird"></i>
            </div>
          </div>
          <div class="care-content">
            <h3>Bird Care</h3>
            <p>Everything about bird diet, cage maintenance, socialization, and health monitoring.</p>
            <a href="bird-care.php" class="care-link">
              <span>Read Guide</span>
              <i data-lucide="arrow-right"></i>
            </a>
          </div>
        </div>

      </div>
    </div>
  </section>

  <!-- CTA Section -->
  <section class="cta-section">
    <div class="cta-decoration cta-decoration-1"></div>
    <div class="cta-decoration cta-decoration-2"></div>
    <div class="container">
      <div class="cta-content">
        <div class="cta-icon">
          <i data-lucide="heart"></i>
        </div>
        <h2>Meet the pets looking for a home</h2>
        <p>Check each listing for age, breed, location and seller details.</p>
        <a href="find-pet.php" class="btn btn-primary btn-large">
          <span>Start Your Search</span>
          <i data-lucide="arrow-right"></i>
        </a>
      </div>
    </div>
  </section>

  <!-- Footer -->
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
    // Initialize Lucide icons
    lucide.createIcons();
  </script>


</body>

</html>