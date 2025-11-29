<?php
$shopName = "My Flower Shop";
$ownerName = "Chriztia Nicole Pangilinan";
$university = "Holy Angel University";
$roseQty = 3;
$tulipQty = 5;
$daisyQty = 2; // Added another flower
$orchidQty = 4; // Added another flower

$totalQty = $roseQty + $tulipQty + $daisyQty + $orchidQty;
$moreRoses = $roseQty > $tulipQty;

$stockMessage = "";
if ($totalQty > 15) {
    $stockMessage = "We have plenty of flowers in stock!";
} elseif ($totalQty >= 8) {
    $stockMessage = "We have enough flowers for today.";
} else {
    $stockMessage = "Warning: Low flower stock!";
}

// Flower details with description and price
$flowers = [
    ["name" => "Roses", "qty" => $roseQty, "price" => 50, "desc" => "Classic red roses, symbol of love."],
    ["name" => "Tulips", "qty" => $tulipQty, "price" => 40, "desc" => "Bright and colorful tulips for all occasions."],
    ["name" => "Daisies", "qty" => $daisyQty, "price" => 30, "desc" => "Fresh white daisies, cheerful and cute."],
    ["name" => "Orchids", "qty" => $orchidQty, "price" => 70, "desc" => "Exotic orchids, elegant and rare."]
];
?>
<!DOCTYPE html>
<html>
<head>
  <link rel="stylesheet" href="css/styles.css">
  <title>Flower Shop - Quantity Check</title>
</head>
<body>

<?php include 'navbar.php'; ?>
<?php include 'header.php'; ?>

<div class="calculation-box">
    <h2>Flower Stock Details</h2>
    
    <p>Total Flowers in Stock: <strong><?= $totalQty ?></strong></p>
    <p>Are there more Roses than Tulips? <strong><?= $moreRoses ? "Yes" : "No" ?></strong></p>
    <p><strong><?= $stockMessage ?></strong></p>

    <h3>Individual Flower Stock:</h3>
    <table style="margin: 0 auto; color: #fbccbf; border-collapse: collapse;">
        <tr>
            <th style="padding: 10px; border-bottom: 1px solid #fcba63;">Flower</th>
            <th style="padding: 10px; border-bottom: 1px solid #fcba63;">Quantity</th>
            <th style="padding: 10px; border-bottom: 1px solid #fcba63;">Price per Stem (PHP)</th>
            <th style="padding: 10px; border-bottom: 1px solid #fcba63;">Description</th>
        </tr>
        <?php foreach ($flowers as $flower): ?>
            <tr>
                <td style="padding: 10px;"><?= $flower['name'] ?></td>
                <td style="padding: 10px;"><?= $flower['qty'] ?></td>
                <td style="padding: 10px;"><?= $flower['price'] ?></td>
                <td style="padding: 10px;"><?= $flower['desc'] ?></td>
            </tr>
        <?php endforeach; ?>
    </table>

    <h3>Flower Types Available:</h3>
    <ul>
        <?php foreach ($flowers as $flower): ?>
            <li><strong><?= $flower['name'] ?></strong>: <?= $flower['desc'] ?></li>
        <?php endforeach; ?>
    </ul>
</div>

<?php include 'footer.php'; ?>
</body>
</html>
