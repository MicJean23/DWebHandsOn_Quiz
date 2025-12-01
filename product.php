<?php
    $name = 'Cookie Monsters';
    $greeting = 'Hello! Welcome';

if ($name) {
$greeting .= " , " . $name;
}

$product = "Smores";
$cost = "85";
$totals = [];

for ($i = 1; $i <= 10; $i++) {
    $subtotal = $cost * $i;
    $discount = ($cost / 100) * (4*$i);
    $total[$i] = $subtotal - $discount;
}

?>
<DOCTYPE html>
<html>
<head>
    <title>Cookie Shop</title>
    <link rel = "stylesheet" href = "css/styles.css">
    </head>
    <body>
        <?php include 'includes/header.php'; ?>
        <h1><?= $greeting ?></h1>
        <h2>Our Cookies: <?= $product ?></h2>
        <table>
            <tr>
                <th>Cookie</th>
                <th>Price</th>
            </tr>
    <?php
    foreach ($totals as $quantity => $price) {
    echo "<tr>";
    echo "<td>" , $quantity , " ", ($quantity > 1 ? "cookie" ; "cookie"). "</td>"
    echo "<td>$" . number_format($price, 2) . "</td>"
}
        </table>
    </body>
</html>

<?php include 'includes/header.php'; ?>
