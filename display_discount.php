<?php
$product_description = filter_input(INPUT_POST, 'product_description');
$list_price = filter_input(INPUT_POST, 'list_price', FILTER_VALIDATE_FLOAT);
$discount_percent = filter_input(INPUT_POST, 'discount_percent', FILTER_VALIDATE_FLOAT);

$discount_amount = $list_price * $discount_percent / 100;
$discount_price = $list_price - $discount_amount;

$list_price_f = "$" . number_format($list_price, 2);
$discount_percent_f = $discount_percent . "%";
$discount_amount_f = "$" . number_format($discount_amount, 2);
$discount_price_f = "$" . number_format($discount_price, 2);

$product_description = htmlspecialchars($product_description);
$discount_percent_f = htmlspecialchars($discount_percent) . "%";
?>
<!DOCTYPE html>
<html>
<head>
    <title>Product Discount Calculator</title>
    <link rel="stylesheet" type="text/css" href="main.css">
</head>
<body>
    <h1>Product Discount Calculator</h1>
    <p><b>Product Description:</b> <?php echo $product_description; ?></p>
    <p><b>List Price:</b> <?php echo $list_price_f; ?></p>
    <p><b>Standard Discount:</b> <?php echo $discount_percent_f; ?></p>
    <p><b>Discount Amount:</b> <?php echo $discount_amount_f; ?></p>
    <p><b>Discount Price:</b> <?php echo $discount_price_f; ?></p>
</body>
</html>
