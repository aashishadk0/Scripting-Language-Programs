<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Details</title>
</head>

<body>
    <?php
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $phone = $_POST['phone'];

    echo "<h1>First Name: $fname</h1>";
    echo "<h1>Last Name: $lname</h1>";
    echo "<h1>Phone Number: $phone</h1>";
    ?>
</body>

</html>