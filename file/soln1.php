<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <?php
    $number = $_POST['number'];
    $reverse = strrev($number);
    if ($number == $reverse) {
        echo "$number  is a palindrome number.";
    } else {
        echo "$number is not a palindrome number.";
    }
    ?>
</body>

</html>