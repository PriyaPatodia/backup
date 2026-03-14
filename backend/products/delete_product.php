<?php
include("../config/db.php");

$id = $_POST['id'];

$sql = "DELETE FROM products WHERE id=$id";

if($conn->query($sql)){
    echo "Product Deleted";
}else{
    echo "Error";
}
?>