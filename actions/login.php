<?php

require_once "../classes/User.php";

// Create an obj
$user = new User;

//Call the method
$user->login($_POST);
// print_r($_POST);
?>