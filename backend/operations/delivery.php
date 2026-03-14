<?php
include("../config/db.php");

$product_id = $_POST['product_id'];
$customer = $_POST['customer'];
$quantity = $_POST['quantity'];

$conn->query("INSERT INTO deliveries(product_id,customer,quantity)
VALUES('$product_id','$customer','$quantity')");

$conn->query("UPDATE products
SET stock = stock - $quantity
WHERE id=$product_id");

echo "Delivery Done";
?>