<?php

include 'C:\xampp\htdocs\kredo\the-company\classes\User.php';

$user = new User;

$user->update($_POST, $_FILES);
?>