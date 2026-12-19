<?php
// Start session for navigation (same as homepage)
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bird Care Guide - LovPet 🦜</title>
    
    <!-- Main Stylesheet (from homepage) -->
    <link rel="stylesheet" href="style.css">
    <!-- Additional Bird Care specific styles -->
    <link rel="stylesheet" href="bird-care.css">
    
    <!-- Google Fonts & Lucide Icons -->
    
    <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

    <!-- ===== NAVIGATION (Dynamic, same as homepage, NO TOP BAR) ===== -->
    <?php require __DIR__.'/navigation.php'; ?>

    <!-- ===== HERO SECTION (Bird Care specific) ===== -->
    <section class="lp-feature lp-guide">
        <div class="lp-intro">
            <span>LovPet &nbsp; / &nbsp; Care guides</span>
            <h1>Bird care</h1>
            <p>Compare popular pet birds and learn how to plan their diet, housing and daily care.</p>
            <div><a href="#breeds" class="lp-action">Explore breeds <i data-lucide="arrow-down"></i></a><a href="#tips">Care tips</a></div>
        </div>
        <img src="img/29.jpg" alt="A scarlet macaw in flight">
    </section>

    <!-- ===== POPULAR BIRD BREEDS SECTION ===== -->
    <section id="breeds" class="breeds-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Popular Breeds</span>
                <h2>Find Your Feathered Companion</h2>
                <p>Each breed has unique traits. Learn about their personality, care needs, and more.</p>
            </div>
            <div class="breeds-grid">
                <!-- Parrot -->
                <div class="breed-card">
                    <div class="breed-image">
                        <img src="img/29.jpg" alt="Parrot">
                        <div class="breed-overlay">
                            <span class="breed-tag">Talking</span>
                        </div>
                    </div>
                    <div class="breed-content">
                        <h3>Parrot</h3>
                        <div class="breed-stats">
                            <span><i data-lucide="zap"></i> Energy: High</span>
                            <span><i data-lucide="scissors"></i> Grooming: Moderate</span>
                            <span><i data-lucide="mic"></i> Mimicry: Excellent</span>
                        </div>
                        <p>Intelligent, social, and long-lived. Parrots need daily interaction and mental stimulation. Provide plenty of toys and out-of-cage time.</p>
                        
                    </div>
                </div>
                <!-- Canary -->
                <div class="breed-card">
                    <div class="breed-image">
                        <img src="img/30.webp" alt="Canary">
                        <div class="breed-overlay">
                            <span class="breed-tag">Songbird</span>
                        </div>
                    </div>
                    <div class="breed-content">
                        <h3>Canary</h3>
                        <div class="breed-stats">
                            <span><i data-lucide="zap"></i> Energy: Moderate</span>
                            <span><i data-lucide="scissors"></i> Grooming: Low</span>
                            <span><i data-lucide="music"></i> Singing: Excellent</span>
                        </div>
                        <p>Small, lively, and melodic. Canaries are easy to care for and enjoy a spacious cage with perches. Males are famous for their beautiful songs.</p>
                        
                    </div>
                </div>
                <!-- Budgie (Parakeet) -->
                <div class="breed-card">
                    <div class="breed-image">
                        <img src="img/31.jpeg" alt="Budgie">
                        <div class="breed-overlay">
                            <span class="breed-tag">Beginner Friendly</span>
                        </div>
                    </div>
                    <div class="breed-content">
                        <h3>Budgie</h3>
                        <div class="breed-stats">
                            <span><i data-lucide="zap"></i> Energy: High</span>
                            <span><i data-lucide="scissors"></i> Grooming: Low</span>
                            <span><i data-lucide="brain"></i> Trainability: High</span>
                        </div>
                        <p>Playful, affectionate, and easy to tame. Budgies thrive in pairs or groups. Provide a varied diet and plenty of toys to keep them happy.</p>
                        
                    </div>
                </div>
                <!-- Cockatiel -->
                <div class="breed-card">
                    <div class="breed-image">
                        <img src="img/Cockatiel.jpg" alt="Cockatiel">
                        <div class="breed-overlay">
                            <span class="breed-tag">Whistler</span>
                        </div>
                    </div>
                    <div class="breed-content">
                        <h3>Cockatiel</h3>
                        <div class="breed-stats">
                            <span><i data-lucide="zap"></i> Energy: Moderate</span>
                            <span><i data-lucide="scissors"></i> Grooming: Low</span>
                            <span><i data-lucide="mic"></i> Mimicry: Good</span>
                        </div>
                        <p>Gentle, crest-headed birds that love head scratches. Cockatiels are great for families and can learn to whistle tunes.</p>
                        
                    </div>
                </div>
                <!-- Lovebird -->
                <div class="breed-card">
                    <div class="breed-image">
                        <img src="img/Lovebird.jpg" alt="Lovebird">
                        <div class="breed-overlay">
                            <span class="breed-tag">Affectionate</span>
                        </div>
                    </div>
                    <div class="breed-content">
                        <h3>Lovebird</h3>
                        <div class="breed-stats">
                            <span><i data-lucide="zap"></i> Energy: High</span>
                            <span><i data-lucide="scissors"></i> Grooming: Low</span>
                            <span><i data-lucide="heart"></i> Bonding: Strong</span>
                        </div>
                        <p>Small parrots that form deep bonds. Lovebirds need a companion (human or bird) and plenty of toys. They are active and curious.</p>
                        
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== ESSENTIAL CARE TIPS SECTION ===== -->
    <section id="tips" class="tips-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Essential Care</span>
                <h2>How to Keep Your Bird Happy & Healthy</h2>
                <p>Simple daily habits that make a big difference.</p>
            </div>
            <div class="tips-grid">
                <!-- Nutrition -->
                <div class="tip-card">
                    <div class="tip-icon-wrapper">
                        <i data-lucide="utensils"></i>
                    </div>
                    <h3>Nutrition & Diet</h3>
                    <ul class="tip-list">
                        <li>High-quality pellets as base diet</li>
                        <li>Fresh vegetables & fruits daily</li>
                        <li>Limit seeds (treats only)</li>
                        <li>Avoid avocado, chocolate, caffeine</li>
                    </ul>
                </div>
                <!-- Cage & Housing -->
                <div class="tip-card">
                    <div class="tip-icon-wrapper">
                        <i data-lucide="home"></i>
                    </div>
                    <h3>Cage & Housing</h3>
                    <ul class="tip-list">
                        <li>Wider cage is better than tall</li>
                        <li>Bar spacing appropriate for species</li>
                        <li>Multiple perches of different sizes</li>
                        <li>Clean cage weekly, food bowls daily</li>
                    </ul>
                </div>
                <!-- Grooming -->
                <div class="tip-card">
                    <div class="tip-icon-wrapper">
                        <i data-lucide="scissors"></i>
                    </div>
                    <h3>Grooming & Hygiene</h3>
                    <ul class="tip-list">
                        <li>Provide shallow water for bathing</li>
                        <li>Trim nails & beak (vets only)</li>
                        <li>Never trim flight feathers fully</li>
                        <li>Check for overgrown beak</li>
                    </ul>
                </div>
                <!-- Health -->
                <div class="tip-card">
                    <div class="tip-icon-wrapper">
                        <i data-lucide="activity"></i>
                    </div>
                    <h3>Health & Wellness</h3>
                    <ul class="tip-list">
                        <li>Annual avian vet check-ups</li>
                        <li>Watch for sneezing, fluffed feathers</li>
                        <li>Quarantine new birds for 30 days</li>
                        <li>Provide UV lighting for indoor birds</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== BIRD ESSENTIALS SHOP SECTION ===== -->
    <section class="essentials-section">
        <div class="container">
            <div class="section-header">
                <span class="section-badge">Shop Essentials</span>
                <h2>Everything Your Bird Needs</h2>
                <p>Food, cages, toys, health supplies — we've got it covered.</p>
            </div>
            <div class="essentials-grid">
                <div class="essential-card">
                    <div class="essential-icon">
                        <i data-lucide="package"></i>
                    </div>
                    <h3>Bird Food</h3>
                    <p>Pellets, seeds, and treats for all species.</p>
                    <a href="product.php" class="essential-link">Shop Food →</a>
                </div>
                <div class="essential-card">
                    <div class="essential-icon">
                        <i data-lucide="home"></i>
                    </div>
                    <h3>Cages & Stands</h3>
                    <p>Spacious, safe cages with appropriate bar spacing.</p>
                    <a href="product.php" class="essential-link">Shop Cages →</a>
                </div>
                <div class="essential-card">
                    <div class="essential-icon">
                        <i data-lucide="puzzle"></i>
                    </div>
                    <h3>Toys & Enrichment</h3>
                    <p>Chew toys, swings, bells, and foraging toys.</p>
                    <a href="product.php" class="essential-link">Shop Toys →</a>
                </div>
                <div class="essential-card">
                    <div class="essential-icon">
                        <i data-lucide="pill"></i>
                    </div>
                    <h3>Health & Supplements</h3>
                    <p>Vitamins, mite sprays, beak conditioners.</p>
                    <a href="product.php" class="essential-link">Shop Health →</a>
                </div>
            </div>
        </div>
    </section>

    <!-- ===== CTA SECTION ===== -->
    <section class="cta-section">
        <div class="cta-decoration cta-decoration-1"></div>
        <div class="cta-decoration cta-decoration-2"></div>
        <div class="container">
            <div class="cta-content">
                <div class="cta-icon">
                    <i data-lucide="heart"></i>
                </div>
                <h2>Ready to Welcome a Bird?</h2>
                <p>Browse our available birds or schedule a vet consultation.</p>
                <a href="find-pet.php" class="btn btn-primary btn-large">
                    <span>Find Your Bird</span>
                    <i data-lucide="arrow-right"></i>
                </a>
            </div>
        </div>
    </section>

    <!-- ===== FOOTER (Exact copy from homepage, no top bar) ===== -->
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

    <!-- Lucide Icons Initialization -->
    <script>
        lucide.createIcons();
    </script>
<a class="lp-credit" href="Credits.txt">Photo credits</a>
</body>
</html>