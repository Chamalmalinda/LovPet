<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$orderId = isset($_GET['order_id']) ? intval($_GET['order_id']) : 0;

if ($orderId === 0) {
    header("Location: index.php");
    exit();
}

$conn = new mysqli("localhost", "root", "", "lovpet_db");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch order details
$orderQuery = $conn->query("SELECT * FROM orders WHERE id = $orderId AND user_id = {$_SESSION['user_id']}");
$order = $orderQuery->fetch_assoc();

if (!$order) {
    header("Location: index.php");
    exit();
}

$details = ($_GET['view'] ?? '') === 'details';
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order Successful - LovPet</title>
    <link rel="stylesheet" href="order-success.css">
    
    <script src="lucide.js"></script>
  <link rel="stylesheet" href="lovpet.css">
  <script defer src="lovpet.js"></script>
</head>
<body>
<?php if (isset($_SESSION['flash'])): ?>
<div hidden id="lp-flash"><?= htmlspecialchars($_SESSION['flash']) ?></div>
<?php unset($_SESSION['flash']); endif ?>
    <div class="success-container">
        <div class="success-icon">
            <i data-lucide="<?= $details ? 'receipt' : 'check' ?>"></i>
        </div>
        
        <h1><?= $details ? 'Order details' : 'Order placed successfully' ?></h1>
        
        <div class="order-number">
            Order #<?= $orderId ?>
        </div>
        
        <?php if (!$details): ?><p>Thank you for your order! We've received your request and will process it shortly. You'll receive updates on your contact number.</p><?php endif ?>
        
        <div class="order-details">
            <div class="detail-row">
                <span class="detail-label">Order Date</span>
                <span class="detail-value"><?= date('M d, Y - h:i A', strtotime($order['order_date'])) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Total Amount</span>
                <span class="detail-value">LKR <?= number_format($order['total_amount']) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Payment Method</span>
                <span class="detail-value"><?= htmlspecialchars($order['payment_method']) ?></span>
            </div>
            <div class="detail-row">
                <span class="detail-label">Status</span>
                <span class="detail-value"><?= ucfirst($order['status']) ?></span>
            </div>
        </div>
        
        <div class="button-group">
            <a href="buyer_dashboard.php" class="btn btn-primary">
                <i data-lucide="layout-dashboard"></i>
                <span>View Dashboard</span>
            </a>
            <a href="find-pet.php" class="btn btn-secondary">
                <i data-lucide="search"></i>
                <span>Continue Shopping</span>
            </a>
        </div>
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>
</html>