<?php

require_once "../classes/Product.php";

// Create an object
$product = new Product;

// Call the method
$product->store($_POST);
// print_r($_POST);
?>