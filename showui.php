<?php
$name = $_POST['name'];
$email = $_POST['email'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$faculty = $_POST['faculty'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Show Ui</title>
</head>

<body>
    <ul>
        <li>Name:
            <?php echo $name; ?>
        </li>
        <li>Email:
            <?php echo $email; ?>
        </li>
        <li>Phone:
            <?php echo $phone; ?>
        </li>
        <li>Gender:
            <?php echo $gender; ?>
        </li>
        <li>Faculty:
            <?php echo $faculty; ?>
        </li>
    </ul>
</body>

</html>