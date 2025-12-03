<?php
$flowers = [
    ["Red Roses Bouquet", 1500, 98, 4.9],
    ["Sunflowers Bouquet", 1200, 95, 4.8],
    ["Carnations Arrangement", 1300, 92, 4.7]
];

$ownerName = "Chriztia Nicole Pangilinan";
$university = "Holy Angel University";
?>
<!DOCTYPE html>
<html>
<head>
    <link rel="stylesheet" href="css/styles.css">
    <title>Flower List | My Flower Shop</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'header.php'; ?>

<div class="calculation-box">
    <h2>Flower List</h2>

    <?php for($i = 0; $i < count($flowers); $i++): ?>
        <div class="flower-item">
            <h3><?= $flowers[$i][0] ?></h3>
            <p>Price: <?= $flowers[$i][1] ?> PHP</p>
            <p>Popularity: <?= $flowers[$i][2] ?>%</p>
            <p>Rating: <?= $flowers[$i][3] ?></p>

            <?php if($flowers[$i][3] >= 4.8): ?>
                <p><strong>⭐ Highly Rated!</strong></p>
            <?php endif; ?>
        </div>
    <?php endfor; ?>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
