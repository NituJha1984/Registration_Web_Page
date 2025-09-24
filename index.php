<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Registration</title>
</head>
<body>
    <h2>Register New Employee</h2>
    <form action="create.php" method="POST">
        <label for="name">Name:</label><br>
        <input type="text" id="name" name="name" required><br><br>

        <label for="email">Email:</label><br>
        <input type="email" id="email" name="email" required><br><br>

        <label for="phone">Phone:</label><br>
        <input type="text" id="phone" name="phone"><br><br>

      <!-- <label for="address">Address:</label><br>
        <input type="text" id="address" name="address"><br><br> -->

        <label for="department">Department:</label><br>
        <input type="text" id="department" name="department"><br><br>

        <input type="submit" value="Register">
    </form>
</body>
</html>