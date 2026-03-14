<?php
include("../config/db.php");

$product_id = $_POST['product_id'];
$quantity = $_POST['quantity'];
$reason = $_POST['reason'];

$conn->query("INSERT INTO adjustments(product_id,quantity,reason)
VALUES('$product_id','$quantity','$reason')");

$conn->query("UPDATE products
SET stock = stock + $quantity
WHERE id=$product_id");

echo "Stock Adjusted";
?>