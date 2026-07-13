<?php

$fname = $_POST['fname'];
$lname = $_POST['lname'];
$email = $_POST['email'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];

if ($password === $confirm_password) {
    echo "Welcome $fname $lname! Your email is $email.";
} else {
    echo "Passwords do not match. Please try again.";
}

?>