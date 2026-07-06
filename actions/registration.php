<?php

require_once "../classes/User.php";

//Create an object
$user = new User;

// Call the methods
$user->store($_POST); // $_POST holds all the data from in views/register.php


?>