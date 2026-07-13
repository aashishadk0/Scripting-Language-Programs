<!-- WAP to get the username and password from user and submit it. If username is 'admin' and password is 'admin@123',then display login successfull, otherwise display invalid login credentials.(incorrect username and password message must be in red color) -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page Demo</title>
</head>

<body>
    <form action="3.php" method="post">
        <label for="username">Username:</label>
        <input type="text" id="username" name="username" required><br><br>

        <label for="password">Password:</label>
        <input type="password" id="password" name="password" required><br><br>

        <input type="submit" value="Login">
    </form>
    <br>
    <?php
    if (isset($_POST['username']) && isset($_POST['password'])) {
        $username = $_POST['username'];
        $password = $_POST['password'];

        if ($username === 'admin' && $password === 'admin@123') {
            echo "<p style='color: green;'>Login successful</p>";
        } else {
            echo "<p style='color: red;'>Invalid login credentials</p>";
        }
    }
    ?>
</body>

</html>