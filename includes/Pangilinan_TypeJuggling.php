<?php
$flowerPrice = 1500;
$quantity = 3;
$totalPrice = $flowerPrice * $quantity;

$hasDiscount = true;
$discountAmount = 200;
$finalPrice = $totalPrice - ($hasDiscount * $discountAmount);

$remainingDiscounts = 3; 

$ownerName = "Chriztia Nicole Pangilinan";
$university = "Holy Angel University";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
    <title>Price Summary | My Flower Shop</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'header.php'; ?>

<div class="calculation-box">
    <h2>Price Summary</h2>
    
    <p>Flower Price: <?= $flowerPrice ?> PHP</p>
    <p>Quantity: <?= $quantity ?></p>
    <p>Total Price: <?= $totalPrice ?> PHP</p>
    <p><strong>Discount Applied: <?= $hasDiscount ? $discountAmount : 0 ?> PHP</strong></p>
    <p><strong>Final Price: <?= $finalPrice ?> PHP</strong></p>

    <h3>Remaining Discount Coupons:</h3>
    <ul>
        <?php while($remainingDiscounts > 0): ?>
            <li>Discount coupon available (<?= $remainingDiscounts ?> left)</li>
            <?php $remainingDiscounts--; ?>
        <?php endwhile; ?>
    </ul>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
