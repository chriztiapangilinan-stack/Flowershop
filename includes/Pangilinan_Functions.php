<?php
declare(strict_types=1);

$ownerName = "Chriztia Nicole Pangilinan";
$university = "Holy Angel University";
$tax_rate = 12; 

$products = [
    "Red Roses Bouquet" => ["price" => 1200, "stock" => 8],
    "Sunflowers Bouquet" => ["price" => 800, "stock" => 15],
    "Carnations Arrangement" => ["price" => 500, "stock" => 5],
    "Tulip Basket" => ["price" => 1000, "stock" => 12],
    "Orchid Vase" => ["price" => 1400, "stock" => 6],
    "Daisy Fresh Bundle" => ["price" => 400, "stock" => 9],
];

function get_reorder_message(int $stock): string {
    return ($stock < 10) ? "Yes" : "No";
}

function get_total_value(float $price, int $qty): float {
    return $price * $qty;
}

function get_tax_due(float $price, int $qty, int $tax_rate = 0): float {
    return ($price * $qty) * ($tax_rate / 100);
}

?>
<!DOCTYPE html>
<html>
<head>
    <title>Stock Monitor | My Flower Shop</title>
    <link rel="stylesheet" href="css/styles.css">
    <link rel="stylesheet" href="css/functions.css">
</head>

<body>

<?php include "navbar.php"; ?>
<?php include "header.php"; ?>

<main>
    <div class="calcbox">
        <h2>Flower Stock Monitoring</h2>

        <table class="stock-table">
            <tr>
                <th>Product</th>
                <th>Stock</th>
                <th>Re-Order</th>
                <th>Total Value</th>
                <th>Tax Due</th>
            </tr>

            <?php foreach ($products as $product_name => $data): ?>
                <?php
                    $price = $data["price"];
                    $stock = $data["stock"];
                ?>
                <tr>
                    <td><?= $product_name ?></td>
                    <td><?= $stock ?></td>
                    <td><?= get_reorder_message($stock) ?></td>
                    <td>₱<?= number_format(get_total_value($price, $stock), 2) ?></td>
                    <td>₱<?= number_format(get_tax_due($price, $stock, $tax_rate), 2) ?></td>
                </tr>
            <?php endforeach; ?>

        </table>
    </div>
</main>

<?php include "footer.php"; ?>

</body>
</html>
