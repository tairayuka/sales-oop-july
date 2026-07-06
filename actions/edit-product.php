<?php

require_once "../classes/Product.php"; // import Product class

// Create an object
$product = new Product;

// Call the method
$product->update($_POST);
// print_r($_POST);
?>