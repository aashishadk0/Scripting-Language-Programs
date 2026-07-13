<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input form</title>
</head>

<body>
    <form action="showui.php" method="post">
        <label for="fname">Name:</label>
        <input type="text" id="name" name="name" required><br><br>
        <label for="email">Email:</label>
        <input type="email" id="email" name="email" required><br><br>
        <label>Phone:</label>
        <input type="tel" id="phone" name="phone" required><br><br>
        <label>Gender:</label><br>
        Male
        <input type="radio" id="male" name="gender" value="male" required>
        Female
        <input type="radio" id="female" name="gender" value="female" required>
        <br><br>
        <label>Faculty</label>
        <select name="faculty" id="faculty" required>
            <option value="science">Science</option>
            <option value="arts">Arts</option>
            <option value="commerce">Commerce</option>
        </select>
        <br><br>
        <input type="submit" value="Submit">
    </form>


</body>

</html>