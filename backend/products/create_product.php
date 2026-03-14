<?php
include("../config/db.php");

$name = $_POST['name'] ?? "Steel Rod";
$sku = $_POST['sku'] ?? "ST001";
$category = $_POST['category'] ?? "Metal";
$unit = $_POST['unit'] ?? "kg";
$stock = $_POST['stock'] ?? 100;

$sql = "INSERT INTO products(name,sku,category,unit,stock)
VALUES('$name','$sku','$category','$unit','$stock')";

if($conn->query($sql)){
    echo "Product Created";
}else{
    echo "Error";
}
?>