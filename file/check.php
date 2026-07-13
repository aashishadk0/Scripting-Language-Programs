<?php
session_start();
if (isset($_POST['username']) && isset($_POST['email']) && isset($_POST['password'])) {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $_SESSION['username'] = $username;
    if ($email === "admin@gmail.com" && $password === "admin@123") {
        header("Location: welcome.php");
    } else {
        echo "<p style='color: red;'>Invalid login credentials</p>";
        echo "<a href='login.php'>Go back to login page</a>";
    }
}
?>