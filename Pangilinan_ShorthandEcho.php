<?php
$shopName = "My Flower Shop";

$flowers = [
    ["Red Roses Bouquet", 1500, 98, 4.9],
    ["Sunflowers Bouquet", 1200, 95, 4.7],
    ["Carnations Arrangement", 950, 88, 4.6]
];

$ownerName = "Chriztia Nicole Pangilinan";
$university = "Holy Angel University";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
    <title><?= $shopName ?> | Flowers</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'header.php'; ?>

<div class="calculation-box">
    <h2>Welcome to <?= $shopName ?></h2>
    <h3>Premium Selection</h3>

    <?php foreach($flowers as $f): ?>
        <div class="flower-item">
            <h3><?= $f[0] ?></h3>
            <p>Price: <?= $f[1] ?> PHP</p>
            <p>Popularity: <?= $f[2] ?>%</p>
            <p>Rating: <?= $f[3] ?></p>

            <?php if($f[2] >= 95): ?>
                <p><strong>Best Seller!</strong></p>
            <?php endif; ?>
        </div>
    <?php endforeach; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
