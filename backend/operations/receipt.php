<?php
include("../config/db.php");

$_POST['product_id'] = 1;
$_POST['supplier'] = "Tata";
$_POST['quantity'] = 20;

$product_id = $_POST['product_id'];
$supplier = $_POST['supplier'];
$quantity = $_POST['quantity'];

$conn->query("INSERT INTO receipts(product_id,supplier,quantity)
VALUES('$product_id','$supplier','$quantity')");

$conn->query("UPDATE products
SET stock = stock + $quantity
WHERE id=$product_id");

echo "Stock Added";
?>