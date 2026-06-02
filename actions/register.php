<?php

include "../classes/User.php";

// Create an object
$user = new User;

// Call the method
$user->store($_POST);
// $_post holds all the data from the form in views/register.php
?>