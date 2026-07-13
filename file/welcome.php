<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Welcome Page</title>
</head>

<body>
    <?php
    session_start();
    if (isset($_SESSION['username'])) {
        echo "<p style='color: green; font-weight:bold;'>Hello " . $_SESSION['username'] . "! WELCOME</p>";
    } else {
        header("Location: login.php");
    }
    ?>
</body>

</html>