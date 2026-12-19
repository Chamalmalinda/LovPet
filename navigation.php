<?php
$currentPage = basename($_SERVER['SCRIPT_NAME']);
$links = ['index.php'=>'Home','find-pet.php'=>'Find a pet','product.php'=>'Shop','display-notice.php'=>'Lost pets','about.php'=>'About'];
$dashboards = ['admin'=>'admin-dashboard.php','buyer'=>'buyer_dashboard.php','seller'=>'seller_dashboard.php'];
?>
<nav class="lp-nav" aria-label="Main">
 <div class="lp-inner">
  <a class="lp-brand" href="index.php"><i data-lucide="paw-print"></i>LovPet</a>
  <button class="lp-toggle" aria-label="Menu" aria-controls="lp-links" aria-expanded="false"><i data-lucide="menu"></i></button>
  <div id="lp-links">
   <?php foreach ($links as $href=>$label): ?>
    <a href="<?= $href ?>" <?= $currentPage===$href?'aria-current="page"':'' ?>><?= $label ?></a>
   <?php endforeach ?>
   <a class="lp-cart" href="cart.php"><i data-lucide="shopping-bag"></i>Cart<?= empty($_SESSION['cart'])?'':' ('.count($_SESSION['cart']).')' ?></a>
   <?php if(isset($_SESSION['user_id'])): ?>
    <a href="<?= $dashboards[$_SESSION['user_type']] ?? 'index.php' ?>">Dashboard</a>
    <a class="lp-action" href="logout.php">Log out</a>
   <?php else: ?>
    <a href="login.php">Log in</a>
    <a class="lp-action" href="register.php">Sign up</a>
   <?php endif ?>
  </div>
 </div>
</nav>
