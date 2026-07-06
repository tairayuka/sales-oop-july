<?php

require_once "../classes/Product.php"; // import Product class

// Create an obj
$product = new Product();

// Call the method
$product->delete($_POST['id']);

?>  