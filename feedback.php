<?php session_start(); ?>
<?php
$conn = new mysqli("localhost", "root", "", "lovpet_db");
if ($conn->connect_error) {
  die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT name, message, created_at FROM feedbacks ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Feedback - LovPet</title>
  
  
  
  <link rel="stylesheet" href="feedback.css" />
  <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>

  <!-- Fixed Home Icon -->
  <a href="index.php" class="back-home" aria-label="Back to Home">
    <i data-lucide="home"></i>
  </a>

  <main class="feedback-main">
    <div class="container">
      <div class="page-header">
        <h1>User Feedback</h1>
        <p class="subtitle">See what our community is saying about LovPet</p>
        <a href="add-feedback.php" class="add-feedback-btn">
          <i data-lucide="plus"></i>
          <span>Add Your Feedback</span>
        </a>
      </div>

      <?php if ($result && $result->num_rows > 0): ?>
        <div class="feedback-grid">
          <?php while ($row = $result->fetch_assoc()): ?>
            <div class="feedback-card">
              <div class="card-header">
                <div class="user-avatar">
                  <i data-lucide="user"></i>
                </div>
                <div class="user-info">
                  <h3><?= htmlspecialchars($row['name']) ?></h3>
                  <span class="date"><?= date("F j, Y", strtotime($row['created_at'])) ?></span>
                </div>
              </div>
              <div class="card-body">
                <p><?= nl2br(htmlspecialchars($row['message'])) ?></p>
              </div>
              <div class="card-decoration">
                <i data-lucide="heart"></i>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      <?php else: ?>
        <div class="empty-state">
          <i data-lucide="message-square"></i>
          <h2>No feedback yet</h2>
          <p>Be the first to share your experience with LovPet!</p>
          <a href="add-feedback.php" class="add-feedback-btn large">
            <i data-lucide="plus"></i>
            <span>Add Feedback</span>
          </a>
        </div>
      <?php endif; ?>
    </div>
  </main>

  <script>
    lucide.createIcons();
  </script>

</body>
</html>